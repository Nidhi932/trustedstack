<?php
/**
 * Argus – Integrity Check Results Page
 *
 * Available variables:
 *  @var array|null $results  Last saved integrity check results.
 */

defined('ABSPATH') || exit;
?>

<div class="wrap">
    <h1>Integrity Check Results</h1>

    <?php if (empty($results)) : ?>
        <div class="notice notice-warning">
            <p>No integrity check results found. The check has not run yet or the results were cleared.</p>
        </div>
        <?php return; ?>
    <?php endif; ?>

    <?php
    $passed    = !empty($results['passed']);
    $timestamp = esc_html($results['timestamp'] ?? 'Unknown');
    $version   = esc_html($results['version'] ?? 'Unknown');
    $modified  = $results['modified'] ?? [];
    $extra     = $results['extra'] ?? [];
    $missing   = $results['missing'] ?? [];
    $suspicious = $results['suspicious'] ?? [];
    ?>

    <!-- Summary -->
    <div class="notice <?php echo $passed ? 'notice-success' : 'notice-error'; ?>" style="padding: 12px;">
        <strong>Status:</strong>
        <?php echo $passed ? '✅ Passed' : '🚨 Failed'; ?>
        &nbsp;|&nbsp;
        <strong>Last Run:</strong> <?php echo $timestamp; ?>
        &nbsp;|&nbsp;
        <strong>WP Version:</strong> <?php echo $version; ?>
    </div>

    <table class="widefat striped" style="margin-top: 16px;">
        <thead>
            <tr>
                <th>Category</th>
                <th>Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Modified Core Files</td>
                <td><?php echo count($modified); ?></td>
            </tr>
            <tr>
                <td>Extra Files (not in checksums)</td>
                <td><?php echo count($extra); ?></td>
            </tr>
            <tr>
                <td>Missing Core Files</td>
                <td><?php echo count($missing); ?></td>
            </tr>
            <tr>
                <td>Suspicious Files</td>
                <td><strong style="color: <?php echo !empty($suspicious) ? '#d63638' : 'inherit'; ?>;"><?php echo count($suspicious); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Suspicious Files -->
    <?php if (!empty($suspicious)) : ?>
        <h2 style="margin-top: 24px; color: #d63638;">🚨 Suspicious Files</h2>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Functions Detected</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($suspicious as $file => $info) : ?>
                    <?php
                    $displayFile = is_array($info) && !empty($info['filePath']) ? $info['filePath'] : $file;
                    $detectedFuncs = [];
                    $detectedLines = [];

                    // New format: ['filePath' => ..., 'matches' => [['funcs' => [...], 'line' => ...], ...]]
                    if (is_array($info) && !empty($info['matches']) && is_array($info['matches'])) {
                        foreach ($info['matches'] as $match) {
                            if (!empty($match['funcs']) && is_array($match['funcs'])) {
                                $detectedFuncs = array_merge($detectedFuncs, $match['funcs']);
                            }
                            if (isset($match['line'])) {
                                $detectedLines[] = (int) $match['line'];
                            }
                        }
                    } else {
                        // Backward-compatible support for legacy format.
                        if (!empty($info['funcs']) && is_array($info['funcs'])) {
                            $detectedFuncs = $info['funcs'];
                        }
                        if (isset($info['line'])) {
                            $detectedLines[] = (int) $info['line'];
                        }
                    }

                    $detectedFuncs = array_values(array_unique($detectedFuncs));
                    $detectedLines = array_values(array_unique($detectedLines));
                    sort($detectedLines);
                    ?>
                    <tr>
                        <td><code><?php echo esc_html($displayFile); ?></code></td>
                        <td>
                            <?php
                            if (!empty($detectedFuncs)) {
                                echo esc_html(implode(', ', $detectedFuncs));
                                if (!empty($detectedLines)) {
                                    echo ' <small>(line ' . esc_html(implode(', ', $detectedLines)) . ')</small>';
                                }
                            } else {
                                echo '—';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Modified Files -->
    <?php if (!empty($modified)) : ?>
        <h2 style="margin-top: 24px;">Modified Core Files</h2>
        <table class="widefat striped">
            <thead>
                <tr><th>File</th></tr>
            </thead>
            <tbody>
                <?php foreach ($modified as $file) : ?>
                    <tr><td><code><?php echo esc_html($file); ?></code></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Missing Files -->
    <?php if (!empty($missing)) : ?>
        <h2 style="margin-top: 24px;">Missing Core Files</h2>
        <table class="widefat striped">
            <thead>
                <tr><th>File</th></tr>
            </thead>
            <tbody>
                <?php foreach ($missing as $file) : ?>
                    <tr><td><code><?php echo esc_html($file); ?></code></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Extra Files -->
    <?php if (!empty($extra)) : ?>
        <h2 style="margin-top: 24px;">Extra Files <small>(not in official checksums)</small></h2>
        <table class="widefat striped">
            <thead>
                <tr><th>File</th></tr>
            </thead>
            <tbody>
                <?php foreach ($extra as $file) : ?>
                    <tr><td><code><?php echo esc_html($file); ?></code></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
