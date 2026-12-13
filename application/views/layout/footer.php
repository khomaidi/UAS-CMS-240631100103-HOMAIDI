</div>

<footer style="background:#123B2C;color:#fff;" class="py-4 mt-5">
    <div class="container d-flex justify-content-between flex-wrap gap-2 kicker">
        <span>© Catatan Pengeluaran</span>
        <span>UAS Pemrograman CMS</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // animasi muncul saat di-scroll
    var io = new IntersectionObserver(function (items) {
        items.forEach(function (it) {
            if (it.isIntersecting) { it.target.classList.add('in'); io.unobserve(it.target); }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.rv').forEach(function (el) { io.observe(el); });
</script>
</body>
</html>