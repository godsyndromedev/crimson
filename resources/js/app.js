import ApexCharts from 'apexcharts';

window.ApexCharts = ApexCharts;

/*
 | Alpine component that renders an ApexCharts chart from a fully-built
 | options object (we build the options in PHP so the dark-red theme lives
 | in one place). Re-initialises automatically when Livewire swaps the node
 | (we change wire:key when the active game filter changes).
 */
document.addEventListener('alpine:init', () => {
    window.Alpine.data('apexChart', (options) => ({
        chart: null,
        init() {
            this.chart = new ApexCharts(this.$el, options);
            this.chart.render();
        },
        destroy() {
            this.chart?.destroy();
        },
    }));
});
