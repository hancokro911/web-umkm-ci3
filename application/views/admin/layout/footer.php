</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($this->session->flashdata('success')): ?>
<script>Swal.fire({icon:'success', title:'Berhasil', text:'<?= html_escape($this->session->flashdata('success')); ?>', timer:2200, showConfirmButton:false});</script>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<script>Swal.fire({icon:'error', title:'Oops', text:'<?= html_escape($this->session->flashdata('error')); ?>'});</script>
<?php endif; ?>
</body>
</html>
