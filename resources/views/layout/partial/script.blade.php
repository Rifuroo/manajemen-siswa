<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables Core + Tailwind Theme -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.tailwindcss.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS & Scrollbar -->
<script src="./assets/js/plugins/chartjs.min.js" async></script>
<script src="./assets/js/plugins/perfect-scrollbar.min.js" async></script>

<!-- Soft UI Script -->
<script src="./assets/js/soft-ui-dashboard-tailwind.js?v=1.0.5" async></script>

<!-- AlpineJS -->
<script src="//unpkg.com/alpinejs" defer></script>

<!-- Inisialisasi DataTables -->
<script>
  $(document).ready(function () {
      $('#siswaTable').DataTable({
          responsive: true,
          language: {
              search: "Cari:",
              lengthMenu: "Tampilkan _MENU_ data per halaman",
              info: "Menampilkan _START_ sampai _END_ dari total _TOTAL_ data",
              paginate: {
                  previous: "Sebelumnya",
                  next: "Berikutnya"
              },
              zeroRecords: "Data tidak ditemukan",
          }
      });
  });
</script>



<!-- Modal Toggle -->
<script>
  function toggleModal(id) {
    document.getElementById(id).classList.toggle('hidden');
  }
</script>
