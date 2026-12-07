<?php
namespace RadAdmin;

class RadAdminAssets
{
    public static function renderUifHead(array $runData): string
    {
        $baseUrl = rtrim((string)($runData['config']['sys']['base_url'] ?? ''), '/');
        $uifUrl = $baseUrl . '/assets/uif/';
        $manifestPath = ($runData['config']['dir']['www'] ?? '') . '/assets/uif/integrity.json';
        $manifest = is_file($manifestPath) ? json_decode((string)file_get_contents($manifestPath), true) : [];
        $css = self::sharedUifUrl($uifUrl, 'uif.css', $manifest['files']['uif.css']['sha256'] ?? '');
        $script = self::sharedUifUrl($uifUrl, 'uif.iife.js', $manifest['files']['uif.iife.js']['sha256'] ?? '');

        $adminUrl = self::radAssetsUrl($runData);

        return '<link href="' . self::escape($css) . '" rel="stylesheet">' . "\n"
            . '<link href="' . self::escape($adminUrl . '/rad-admin.css') . '" rel="stylesheet">' . "\n"
            . '<script src="' . self::escape($script) . '"></script>' . "\n"
            . '<script src="' . self::escape($adminUrl . '/rad-admin.js') . '"></script>' . "\n"
            . self::renderAdminChartHelpers();
    }

    public static function monacoBaseUrl(array $runData): string
    {
        $configuredUrl = trim((string)($runData['config']['sys']['rad_admin_monaco_base_url'] ?? ''));
        if ($configuredUrl !== '') {
            return $configuredUrl;
        }

        $assetUrl = self::radAssetsUrl($runData);
        if ($assetUrl !== '') {
            return $assetUrl . '/monaco/min/vs';
        }

        return '';
    }

    private static function sharedUifUrl(string $base, string $file, string $digest): string
    {
        return $base . $file . (preg_match('/\A[a-f0-9]{64}\z/', $digest) ? '?v=' . $digest : '');
    }

    private static function radAssetsUrl(array $runData): string
    {
        $routeAssetUrl = trim((string)($runData['route']['rad_assets_url'] ?? ''));
        if ($routeAssetUrl !== '') {
            return rtrim($routeAssetUrl, '/');
        }

        $baseUrl = trim((string)($runData['config']['sys']['base_url'] ?? ''));
        if ($baseUrl !== '') {
            return rtrim($baseUrl, '/') . '/rad-admin/assets';
        }

        return '';
    }

    private static function renderAdminChartHelpers(): string
    {
        return <<<'HTML'
<script>
(function(){
    if (window.RadAdminCharts || !window.BatoiUIF || typeof window.BatoiUIF.renderChart !== 'function') {
        return;
    }
    function chartData(config) {
        var labels = (config.data && config.data.labels) || [];
        var datasets = (config.data && config.data.datasets) || [];
        if (!datasets.length) {
            return [];
        }
        if (datasets.length === 1) {
            var values = datasets[0].data || [];
            return labels.map(function(label, index) {
                return { label: String(label), value: Number(values[index] || 0) };
            });
        }
        return labels.map(function(label, index) {
            var values = {};
            datasets.forEach(function(dataset) {
                values[String(dataset.label || 'Series')] = Number((dataset.data || [])[index] || 0);
            });
            return { label: String(label), values: values };
        });
    }
    function chartType(config) {
        var type = config.type || (config.data && config.data.datasets && config.data.datasets[0] && config.data.datasets[0].type) || 'bar';
        if (type === 'doughnut') {
            return 'donut';
        }
        if (type === 'line') {
            return 'line';
        }
        if (type === 'pie') {
            return 'pie';
        }
        if (config.data && config.data.datasets && config.data.datasets.length > 1) {
            return 'grouped-bar';
        }
        return 'bar';
    }
    function svgDataUrl(source) {
        var svg = source && source.tagName && source.tagName.toLowerCase() === 'svg' ? source : source && source.querySelector ? source.querySelector('svg') : null;
        if (!svg || typeof XMLSerializer === 'undefined') {
            return '';
        }
        return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(svg));
    }
    function render(target, config) {
        var source = target && target.getContext ? target : (target && target.canvas ? target.canvas : target);
        var host = document.createElement('div');
        var data = chartData(config || {});
        var options = {
            type: chartType(config || {}),
            legend: true,
            table: false,
            height: source ? Number(source.getAttribute('height') || 220) : 220
        };
        if (source && source.parentNode) {
            source.parentNode.replaceChild(host, source);
        }
        host.className = 'rad-uif-chart';
        host.innerHTML = window.BatoiUIF.renderChart(data, options);
        var instance = {
            el: host,
            canvas: host.querySelector('svg') || host,
            data: data,
            options: options,
            destroy: function() { host.remove(); },
            update: function() { host.innerHTML = window.BatoiUIF.renderChart(this.data, this.options); },
            toDataURL: function() { return svgDataUrl(host); }
        };
        if (instance.canvas && typeof instance.canvas.toDataURL !== 'function') {
            instance.canvas.toDataURL = function() {
                return svgDataUrl(host);
            };
        }
        return instance;
    }
    window.RadAdminCharts = {
        render: render,
        toDataURL: function(instance) {
            return instance && typeof instance.toDataURL === 'function' ? instance.toDataURL() : svgDataUrl(instance && instance.el ? instance.el : instance);
        }
    };
})();
</script>
HTML;
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
