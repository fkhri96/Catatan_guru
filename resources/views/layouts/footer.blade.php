
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

    <script src="{{ asset('sbadmin2/vendor/datatables/jquery.dataTables.min.js') }}""></script>
    <script src="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.js') }}""></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('sbadmin2/js/demo/datatables-demo.js') }}""></script>
    <script src="{{asset('sweetalrt2/dist/sweetalert2.all.min.js')}}"></script>

     @session('success')
    <script>
        Swal.fire({
        title: "Sukses",
        text: "{{ session('success')}}",
        icon: "success"
        });
    </script>
    @endsession
     @session('error')
    <script>
        Swal.fire({
        title: "Gagal",
        text: "{{ session('error')}}",
        icon: "error"
        });
    </script>
    @endsession
</body>

<script>
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
        const input = this.parentElement.querySelector('input');
        const icon = this.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>
<style>
    .tombol-edit-sandi {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .tombol-edit-sandi:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }

    .tombol-edit-sandi:active {
        transform: translateY(1px);
    }

    .tombol-edit-sandi::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .tombol-edit-sandi:focus:not(:active)::after {
        animation: ripple 0.6s ease-out;
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0);
            opacity: 0.5;
        }
        100% {
            transform: scale(20, 20);
            opacity: 0;
        }
    }
</style>
<style>
    /* CSS Tambahan untuk animasi hover */
    .card-hover-animation {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out, color 0.3s ease-in-out;
    }
    .card-hover-animation:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        color: white !important; /* Teks menjadi putih saat di hover */
    }

    /* CSS untuk ukuran font yang lebih kecil di laptop */
    @media (min-width: 992px) { /* Ini berlaku untuk layar desktop (lg ke atas) */
        .card h1 {
            font-size: 3rem; /* Mengurangi ukuran font untuk tampilan desktop */
        }
        .card h5 {
            font-size: 1rem;
        }
    }

    /* CSS untuk ukuran font di layar HP */
    @media (max-width: 767px) {
        .card h1 {
            font-size: 2.5rem; /* Ukuran font lebih kecil untuk layar HP */
        }
        .card h5 {
            font-size: 1rem;
        }
    }

    /* Kustomisasi warna kartu saat hover */
    .card-info-on-hover:hover {
        background-color: #17a2b8 !important; /* Warna info */
    }
    .card-dark-on-hover:hover {
        background-color: #343a40 !important; /* Warna dark */
    }
    .card-warning-on-hover:hover {
        background-color: #ffc107 !important; /* Warna warning */
    }
    .card-hover-animation:hover i {
    opacity: 1 !important; /* Ikon menjadi solid (tidak transparan) saat di-hover */
    }


</style>
<style>
    /* Animasi hover untuk card */
    .card-hover-animation {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out, background-color 0.3s ease-in-out;
    }
    .card-hover-animation:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    /* Warna saat hover */
    .card-task-completed:hover {
        background-color: #28a745 !important; /* Warna hijau */
        color: white !important;
    }
    .card-task-incomplete:hover {
        background-color: #dc3545 !important; /* Warna merah */
        color: white !important;
    }
    /* Ukuran font responsif */
    @media (max-width: 767px) {
        .card h1 {
            font-size: 2.5rem;
        }
        .card h5 {
            font-size: 1rem;
        }
    }
</style>

</html>
