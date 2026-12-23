<script>
    // Global micro-interactions and mechanical feedback
    document.querySelectorAll('button, a').forEach(elem => {
        elem.addEventListener('mousedown', () => {
            elem.classList.add('scale-95');
        });
        elem.addEventListener('mouseup', () => {
            elem.classList.remove('scale-95');
        });
        elem.addEventListener('mouseleave', () => {
            elem.classList.remove('scale-95');
        });
    });

    // Simple Chart Hover Animation
    // Named for the chart: the register page declares its own `bars` (G47).
    const chartBars = document.querySelectorAll('.rounded-t-lg');
    chartBars.forEach(bar => {
        bar.addEventListener('mouseenter', () => {
            bar.style.transform = 'scaleY(1.05)';
        });
        bar.addEventListener('mouseleave', () => {
            bar.style.transform = 'scaleY(1)';
        });
    });
</script>