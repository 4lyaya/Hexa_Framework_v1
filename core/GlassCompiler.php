<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * Glass — Hexa's template engine.
 *
 * Directives:
 *   {{ $var }}                         — escaped echo
 *   {!! $var !!}                       — raw echo
 *   @if(expr) @elseif(expr) @else @endif
 *   @foreach(expr) @endforeach
 *   @for(expr) @endfor
 *   @while(expr) @endwhile
 *   @auth @endauth / @guest @endguest
 *   @env('local') @endenv
 *   @csrf / @method('PUT')
 *   @include('view', ['key' => 'val'])
 *   @component('view', ['key' => 'val']) @endcomponent
 *   @error('field') @enderror
 *   @dump($var)   — pretty dump, continues
 *   @dd($var)     — dump and die
 */
class GlassCompiler
{
    public static function compile(string $content): string
    {
        $content = self::compileRawEchoes($content);
        $content = self::compileEchoes($content);
        $content = self::compileIf($content);
        $content = self::compileLoops($content);
        $content = self::compileAuth($content);
        $content = self::compileEnv($content);
        $content = self::compileCsrf($content);
        $content = self::compileMethod($content);
        $content = self::compileIncludes($content);
        $content = self::compileComponents($content);
        $content = self::compileErrors($content);
        $content = self::compileDump($content);
        return $content;
    }

    // -----------------------------------------------------------------------
    // Echo
    // -----------------------------------------------------------------------

    protected static function compileEchoes(string $c): string
    {
        return preg_replace(
            '/\{\{\s*(.+?)\s*\}\}/s',
            '<?php echo htmlspecialchars((string)($1), ENT_QUOTES); ?>',
            $c
        );
    }

    protected static function compileRawEchoes(string $c): string
    {
        return preg_replace('/\{!!\s*(.+?)\s*!!\}/s', '<?php echo $1; ?>', $c);
    }

    // -----------------------------------------------------------------------
    // Conditionals — uses balanced-paren extractor to fix nested calls
    // e.g. @if(flash('success')) no longer breaks
    // -----------------------------------------------------------------------

    protected static function compileIf(string $c): string
    {
        $c = self::extractDirective($c, 'if',     '<?php if(%s): ?>');
        $c = self::extractDirective($c, 'elseif', '<?php elseif(%s): ?>');
        $c = str_replace('@else',  '<?php else: ?>',  $c);
        $c = str_replace('@endif', '<?php endif; ?>', $c);
        return $c;
    }

    // -----------------------------------------------------------------------
    // Loops
    // -----------------------------------------------------------------------

    protected static function compileLoops(string $c): string
    {
        $c = self::extractDirective($c, 'foreach', '<?php foreach(%s): ?>');
        $c = str_replace('@endforeach', '<?php endforeach; ?>', $c);

        $c = self::extractDirective($c, 'for', '<?php for(%s): ?>');
        $c = str_replace('@endfor', '<?php endfor; ?>', $c);

        $c = self::extractDirective($c, 'while', '<?php while(%s): ?>');
        $c = str_replace('@endwhile', '<?php endwhile; ?>', $c);

        return $c;
    }

    // -----------------------------------------------------------------------
    // Auth
    // -----------------------------------------------------------------------

    protected static function compileAuth(string $c): string
    {
        $c = str_replace('@auth',     '<?php if((new \\Hexa\\Core\\Session())->get("user")): ?>',  $c);
        $c = str_replace('@endauth',  '<?php endif; ?>',                                            $c);
        $c = str_replace('@guest',    '<?php if(!(new \\Hexa\\Core\\Session())->get("user")): ?>', $c);
        $c = str_replace('@endguest', '<?php endif; ?>',                                            $c);
        return $c;
    }

    // -----------------------------------------------------------------------
    // @env('local') ... @endenv
    // -----------------------------------------------------------------------

    protected static function compileEnv(string $c): string
    {
        $c = preg_replace(
            "/@env\s*\('([^']+)'\)/",
            "<?php if((\$_ENV['APP_ENV'] ?? 'production') === '$1'): ?>",
            $c
        );
        $c = str_replace('@endenv', '<?php endif; ?>', $c);
        return $c;
    }

    // -----------------------------------------------------------------------
    // CSRF & Method
    // -----------------------------------------------------------------------

    protected static function compileCsrf(string $c): string
    {
        return str_replace('@csrf', '<?php echo csrf_field(); ?>', $c);
    }

    protected static function compileMethod(string $c): string
    {
        return preg_replace(
            "/@method\s*\('([^']+)'\)/",
            '<?php echo method_field("$1"); ?>',
            $c
        );
    }

    // -----------------------------------------------------------------------
    // @include('view') / @include('view', ['key' => 'val'])
    // -----------------------------------------------------------------------

    protected static function compileIncludes(string $c): string
    {
        return preg_replace_callback(
            "/@include\s*\(\s*'([^']+)'\s*(?:,\s*(\[[^\]]*\]))?\s*\)/",
            function ($m) {
                $view = $m[1];
                $data = $m[2] ?? 'get_defined_vars()';
                return "<?php echo (new \\Hexa\\Core\\Controller())->renderView('{$view}', {$data}); ?>";
            },
            $c
        );
    }

    // -----------------------------------------------------------------------
    // @component('view', ['slot_data']) ... @endcomponent
    // Content between tags becomes $slot variable inside the component view
    // -----------------------------------------------------------------------

    protected static function compileComponents(string $c): string
    {
        $c = preg_replace_callback(
            "/@component\s*\(\s*'([^']+)'\s*(?:,\s*(\[[^\]]*\]))?\s*\)/",
            function ($m) {
                $view = $m[1];
                $data = $m[2] ?? '[]';
                return "<?php ob_start(); \$__compView = '{$view}'; \$__compData = {$data}; ?>";
            },
            $c
        );

        $c = str_replace(
            '@endcomponent',
            "<?php \$__compData['slot'] = ob_get_clean(); "
            . "echo (new \\Hexa\\Core\\Controller())->renderView(\$__compView, \$__compData); ?>",
            $c
        );

        return $c;
    }

    // -----------------------------------------------------------------------
    // @error('field') ... @enderror
    // -----------------------------------------------------------------------

    protected static function compileErrors(string $c): string
    {
        $c = preg_replace(
            "/@error\s*\(\s*'([^']+)'\s*\)/",
            '<?php if(!empty($errors["$1"])): ?>',
            $c
        );
        $c = str_replace('@enderror', '<?php endif; ?>', $c);
        return $c;
    }

    // -----------------------------------------------------------------------
    // @dump($var) — styled var_dump, continues execution
    // @dd($var)   — styled var_dump then die
    // -----------------------------------------------------------------------

    protected static function compileDump(string $c): string
    {
        $dumpStyle = 'background:#1e1e2e;color:#cdd6f4;padding:1rem 1.25rem;'
                   . 'border-radius:10px;font-size:13px;font-family:monospace;'
                   . 'margin:8px 0;border-left:4px solid #6366f1;overflow:auto;white-space:pre';

        $ddStyle   = 'background:#1e1e2e;color:#f38ba8;padding:1rem 1.25rem;'
                   . 'border-radius:10px;font-size:13px;font-family:monospace;'
                   . 'margin:8px 0;border-left:4px solid #ef4444;overflow:auto;white-space:pre';

        // @dump($var)
        $c = preg_replace_callback('/@dump\s*\((.+?)\)/s', function ($m) use ($dumpStyle) {
            $expr = $m[1];
            return "<?php echo '<pre style=\"{$dumpStyle}\">';"
                 . " ob_start(); var_dump({$expr});"
                 . " echo htmlspecialchars(ob_get_clean(), ENT_QUOTES);"
                 . " echo '</pre>'; ?>";
        }, $c);

        // @dd($var)
        $c = preg_replace_callback('/@dd\s*\((.+?)\)/s', function ($m) use ($ddStyle) {
            $expr = $m[1];
            return "<?php echo '<pre style=\"{$ddStyle}\">';"
                 . " ob_start(); var_dump({$expr});"
                 . " echo htmlspecialchars(ob_get_clean(), ENT_QUOTES);"
                 . " echo '</pre>'; die(); ?>";
        }, $c);

        return $c;
    }

    // -----------------------------------------------------------------------
    // Balanced-paren extractor
    // Fixes the core bug: @if(flash('success')) was breaking because lazy
    // regex stopped at the first ')' inside the string argument.
    // This walks character-by-character tracking depth and string literals.
    // -----------------------------------------------------------------------

    protected static function extractDirective(
        string $content,
        string $directive,
        string $template
    ): string {
        $result  = '';
        $offset  = 0;
        $len     = strlen($content);
        $search  = '@' . $directive . '(';
        $sLen    = strlen($search);

        while (($pos = strpos($content, $search, $offset)) !== false) {
            $result .= substr($content, $offset, $pos - $offset);

            $i       = $pos + $sLen; // character after the opening '('
            $depth   = 1;
            $expr    = '';
            $inStr   = false;
            $strChar = '';

            while ($i < $len && $depth > 0) {
                $ch = $content[$i];

                if ($inStr) {
                    if ($ch === '\\' && isset($content[$i + 1])) {
                        $expr .= $ch . $content[$i + 1];
                        $i   += 2;
                        continue;
                    }
                    if ($ch === $strChar) $inStr = false;
                    $expr .= $ch;
                    $i++;
                    continue;
                }

                if ($ch === '"' || $ch === "'") {
                    $inStr   = true;
                    $strChar = $ch;
                    $expr   .= $ch;
                    $i++;
                    continue;
                }

                if ($ch === '(') { $depth++; $expr .= $ch; }
                elseif ($ch === ')') {
                    $depth--;
                    if ($depth > 0) $expr .= $ch;
                } else {
                    $expr .= $ch;
                }
                $i++;
            }

            $result .= sprintf($template, $expr);
            $offset  = $i;
        }

        return $result . substr($content, $offset);
    }
}
