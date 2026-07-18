    </div>
</main>

<footer class="bg-dark text-white-50 py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div>CinemaTix - Bioskop Ticketing System</div>
        <div>CodeIgniter 4 & MySQL &bull; Payment: Midtrans</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('[data-confirm]').forEach(function (element) {
    element.addEventListener('click', function (event) {
        if (!confirm(element.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
</script>
</body>
</html>
