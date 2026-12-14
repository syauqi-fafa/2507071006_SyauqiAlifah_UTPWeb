document.addEventListener("DOMContentLoaded", function () {
    var tombolHapus = document.querySelectorAll(".btn-hapus");
    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener("click", function (e) {
            var nama = tombol.getAttribute("data-nama");
            if (!confirm("Yakin ingin menghapus data peserta \"" + nama + "\"?")) {
                e.preventDefault();
            }
        });
    });
});