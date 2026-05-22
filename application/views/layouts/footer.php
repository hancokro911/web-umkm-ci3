<?php
// =====================================================
// KONFIGURASI WHATSAPP — ganti nomor & pesan di sini
// =====================================================
$wa_phone   = '6287717758839';
$wa_message = 'Halo, saya ingin bertanya tentang produk di UMKM Mart 😊';
$wa_url     = 'https://wa.me/' . $wa_phone . '?text=' . rawurlencode($wa_message);
?>

<footer class="footer py-5 mt-5">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
        <div>
            <h5 class="fw-bold">UMKM Mart</h5>
            <p class="mb-0 text-white-50">Belanja produk lokal dengan proses checkout yang simpel.</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="text-white-50">&copy; <?= date('Y'); ?> UMKM Mart</span>
        </div>
    </div>
</footer>

<!-- ===== Floating WhatsApp Button ===== -->
<style>
    .wa-float {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 0;
        cursor: pointer;
        text-decoration: none;
    }

    /* Label tooltip yang muncul di sebelah kiri tombol */
    .wa-float__label {
        background: #fff;
        color: #111827;
        font-family: 'Poppins', sans-serif;
        font-size: .8rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 24px 0 0 24px;
        box-shadow: -4px 4px 18px rgba(0, 0, 0, .12);
        white-space: nowrap;
        max-width: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-width .35s ease, opacity .3s ease, padding .3s ease;
        padding-left: 0;
        padding-right: 0;
    }

    .wa-float:hover .wa-float__label {
        max-width: 200px;
        opacity: 1;
        padding: 7px 14px;
    }

    /* Tombol bulat hijau */
    .wa-float__btn {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #25d366;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 28px rgba(37, 211, 102, .45);
        transition: transform .2s ease, box-shadow .2s ease;
        flex-shrink: 0;
    }

    .wa-float__btn i {
        font-size: 1.75rem;
        color: #fff;
        line-height: 1;
    }

    .wa-float:hover .wa-float__btn {
        transform: scale(1.1);
        box-shadow: 0 12px 36px rgba(37, 211, 102, .55);
    }

    /* Efek ping / pulse */
    .wa-float__btn::before {
        content: '';
        position: absolute;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: rgba(37, 211, 102, .35);
        animation: wa-ping 2s ease-out infinite;
    }

    @keyframes wa-ping {
        0% {
            transform: scale(1);
            opacity: .8;
        }

        70% {
            transform: scale(1.6);
            opacity: 0;
        }

        100% {
            transform: scale(1.6);
            opacity: 0;
        }
    }
</style>

<a class="wa-float"
    href="<?= $wa_url; ?>"
    target="_blank"
    rel="noopener noreferrer"
    title="Chat via WhatsApp"
    aria-label="Hubungi kami via WhatsApp">
    <span class="wa-float__label">Chat dengan kami!</span>
    <span class="wa-float__btn">
        <i class="fa-brands fa-whatsapp"></i>
    </span>
</a>
<!-- ===== /Floating WhatsApp Button ===== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($this->session->flashdata('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= html_escape($this->session->flashdata('success')); ?>',
            timer: 2200,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops',
            text: '<?= html_escape($this->session->flashdata('error')); ?>'
        });
    </script>
<?php endif; ?>
</body>

</html>