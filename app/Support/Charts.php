<?php

namespace App\Support;

/**
 * Builds fully-themed ApexCharts option arrays (dark-red CRIMSON palette).
 * Keeping the theme here means every chart looks consistent and the JS layer
 * just renders whatever options it receives.
 */
class Charts
{
    public const CRIMSON = '#e11d2e';

    public const SERIES = ['#e11d2e', '#f0b232', '#8b8b94', '#7a0c18', '#34d399'];

    private static function base(string $type, int $height = 320): array
    {
        return [
            'chart' => [
                'type' => $type,
                'height' => $height,
                'fontFamily' => 'Inter, ui-sans-serif, system-ui, sans-serif',
                'foreColor' => '#a1a1aa',
                'background' => 'transparent',
                'toolbar' => ['show' => false],
                'zoom' => ['enabled' => false],
                'animations' => ['enabled' => true, 'speed' => 450, 'easing' => 'easeinout'],
                'parentHeightOffset' => 0,
            ],
            'grid' => [
                'borderColor' => '#26262c',
                'strokeDashArray' => 4,
                'padding' => ['left' => 8, 'right' => 8],
            ],
            'dataLabels' => ['enabled' => false],
            'legend' => [
                'labels' => ['colors' => '#a1a1aa'],
                'markers' => ['strokeWidth' => 0],
                'fontSize' => '13px',
            ],
            'tooltip' => ['theme' => 'dark'],
            'states' => [
                'hover' => ['filter' => ['type' => 'lighten', 'value' => 0.08]],
            ],
        ];
    }

    /** Smooth area chart (e.g. matches per day). */
    public static function area(array $categories, array $series, int $height = 300): array
    {
        return array_replace_recursive(self::base('area', $height), [
            'series' => $series,
            'colors' => self::SERIES,
            'stroke' => ['curve' => 'smooth', 'width' => 2.5],
            'fill' => [
                'type' => 'gradient',
                'gradient' => ['shadeIntensity' => 1, 'opacityFrom' => 0.35, 'opacityTo' => 0.02, 'stops' => [0, 95]],
            ],
            'xaxis' => [
                'categories' => $categories,
                'axisBorder' => ['show' => false],
                'axisTicks' => ['show' => false],
                'labels' => ['style' => ['fontSize' => '11px', 'colors' => '#71717a']],
                'tooltip' => ['enabled' => false],
            ],
            'yaxis' => ['labels' => ['style' => ['colors' => '#71717a'], 'formatter' => null]],
        ]);
    }

    /** Horizontal bar (e.g. win-rate ranking). */
    public static function bar(array $categories, array $data, string $name, int $height = 340, bool $horizontal = true): array
    {
        return array_replace_recursive(self::base('bar', $height), [
            'series' => [['name' => $name, 'data' => $data]],
            'colors' => [self::CRIMSON],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => $horizontal,
                    'borderRadius' => 6,
                    'borderRadiusApplication' => 'end',
                    'barHeight' => '64%',
                    'columnWidth' => '52%',
                    'distributed' => false,
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
                'axisBorder' => ['show' => false],
                'axisTicks' => ['show' => false],
                'labels' => ['style' => ['fontSize' => '12px', 'colors' => '#a1a1aa']],
            ],
            'yaxis' => ['labels' => ['style' => ['fontSize' => '12px', 'colors' => '#a1a1aa']]],
        ]);
    }

    /** Donut (e.g. map / hero pick distribution). */
    public static function donut(array $labels, array $data, int $height = 300): array
    {
        return array_replace_recursive(self::base('donut', $height), [
            'series' => $data,
            'labels' => $labels,
            'colors' => ['#e11d2e', '#f0b232', '#8b8b94', '#7a0c18', '#34d399', '#b11226', '#52525b'],
            'stroke' => ['width' => 2, 'colors' => ['#121215']],
            'plotOptions' => [
                'pie' => ['donut' => ['size' => '70%', 'labels' => [
                    'show' => true,
                    'total' => ['show' => true, 'label' => 'Всего', 'color' => '#a1a1aa', 'fontSize' => '13px'],
                    'value' => ['color' => '#f4f4f5', 'fontSize' => '24px', 'fontWeight' => 700],
                ]]],
            ],
            'legend' => ['position' => 'bottom', 'labels' => ['colors' => '#a1a1aa']],
        ]);
    }

    /** Radial gauge (e.g. single win-rate). */
    public static function radial(float $value, string $label, int $height = 240): array
    {
        return array_replace_recursive(self::base('radialBar', $height), [
            'series' => [round($value, 1)],
            'labels' => [$label],
            'colors' => [self::CRIMSON],
            'plotOptions' => [
                'radialBar' => [
                    'hollow' => ['size' => '64%'],
                    'track' => ['background' => '#26262c'],
                    'dataLabels' => [
                        'name' => ['color' => '#a1a1aa', 'fontSize' => '13px'],
                        'value' => ['color' => '#f4f4f5', 'fontSize' => '26px', 'fontWeight' => 700, 'formatter' => null],
                    ],
                ],
            ],
            'fill' => [
                'type' => 'gradient',
                'gradient' => ['shade' => 'dark', 'gradientToColors' => ['#f0394a'], 'stops' => [0, 100]],
            ],
        ]);
    }
}
