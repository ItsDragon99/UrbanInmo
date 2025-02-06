import './bootstrap';
import 'flowbite';
import ApexCharts from 'apexcharts';

window.ApexCharts = ApexCharts;

window.chartTheme = () => {
    const dark = document.documentElement.classList.contains('dark');

    return {
        mode: dark ? 'dark' : 'light',
        text: dark ? '#a8a29e' : '#78716c',
        grid: dark ? '#292524' : '#e7e5e4',
        palette: ['#284478', '#bd6343', '#93b0d7', '#78716c', '#dca98d', '#416bad'],
    };
};
