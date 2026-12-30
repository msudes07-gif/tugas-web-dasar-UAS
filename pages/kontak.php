<?php

$title = "HUBUNGI KAMI";

?>

<section class="container-fluid py-3 contact-page">

    <div class="contact-hero mb-4">
        <div class="row align-items-center g-4">

        <div class="col-md-2 text-center">
                <div class="contact-hero-icon">
                    <i class="bi bi-envelope"></i>
                </div>
        </div>

        <div class="col-md-10">
                <h1 class="fw-bold mb-2">
                    <?= $title; ?>
                </h1>

            <p class="mb-2">
                    Jika kamu memiliki pertanyaan, saran, atau ingin berdiskusi,
                    jangan ragu untuk menghubungi saya.
                    Saya akan dengan senang hati membantu.
                </p>

                <div class="contact-hero-line"></div>
            </div>

        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-4">

            <div class="card contact-card h-100">

            <div class="card-header contact-card-header">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Informasi Kontak
                </div>

                <div class="card-body p-4">
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <i class="bi bi-whatsapp"></i>
                        </div>

                    <div>
                            <h6 class="fw-bold mb-1">WhatsApp</h6>
                            <p class="mb-2">
                                Chat langsung dengan kami
                            </p>

                            <span class="contact-label">
                                +62 812 3456 7890
                            </span>
                        </div>
                    </div>

                    <hr>
            <div class="contact-item">
                <div class="contact-item-icon">
                        <i class="bi bi-envelope"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">Email</h6>
                            <p class="mb-2">
                                Kirim email kapan saja
                            </p>

                            <span class="contact-label">
                                mohsudaessi@gmail.com
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">Lokasi</h6>
                            <p class="mb-0">
                                Jln. Raya bettet, Pamekasan, Madura, Jawa Timur, Indonesia
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <div class="col-lg-8">

            <div class="card contact-card h-100">

                <div class="card-header contact-card-header">
                    <i class="bi bi-send-fill me-2"></i>
                    Kirim Pesan
                </div>

                <div class="card-body p-4">

                    <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                                Nama Lengkap
                    </label>
                    <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person-fill"></i>
                                </span>

                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Masukkan nama lengkap Anda..."
                                >
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Email
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>

                                <input
                                    type="email"
                                    class="form-control"
                                    placeholder="Masukkan email Anda..."
                                >
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Pesan
                        </label>

                            <div class="input-group">
                                <span class="input-group-text align-items-start pt-3">
                                    <i class="bi bi-chat-left-dots"></i>
                                </span>

                                <textarea
                                    class="form-control"
                                    rows="3"
                                    placeholder="Tulis pesan Anda di sini..."
                                ></textarea>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="btn btn-success contact-submit-btn w-100"
                        >
                            <i class="bi bi-send-fill me-2"></i>
                            Kirim Pesan
                    </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
    <div class="text-center mt-4">
        <a href="index.php?page=home"
           class="btn btn-success contact-back-btn">

            <i class="bi bi-house-fill me-2"></i>
            Kembali ke Home

        </a>
    </div>

</section>
