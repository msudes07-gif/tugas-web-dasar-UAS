<?php

$title = "SEDIKIT INFO TENTANG FAKULTAS TEKNIK";

?>
<style>
.about-page {
        color: #123b28;
    }
    .about-hero {
        background: linear-gradient(110deg, #d9f5df, #b8e8c5);
        border: 1px solid #9bd9aa;
        border-radius: 18px;
        padding: 35px;
        margin-bottom: 20px;
    }
    .about-hero h1 {
        color: #07552d;
        font-size: 2.8rem;
        font-weight: 800;
    }

.about-hero p {
        color: #17452e;
        font-size: 1.1rem;
        font-style: italic;
    }

    .hero-icon {
        font-size: 6rem;
        text-align: center;
    }
    .about-card {
        background: #ffffff;
        border: 1px solid #a8d9b5;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 3px 10px rgba(0, 70, 30, 0.07);
    }
    .about-card-header {
        background: #07552d;
        color: white;
        padding: 14px 20px;
        font-size: 1.25rem;
        font-weight: bold;
        text-align: center;
}
    .about-card-body {
        padding: 22px;
        
    }

    .about-card-body p {
        font-size: 1rem;
        line-height: 1.7;
    }
.faculty-icon {
        font-size: 5rem;
        color: #08783d;
    }

    .faculty-info {
        line-height: 2;
    }
    .mission-list {
        list-style: none;
        padding-left: 0;
    }
    .mission-list li {
        margin-bottom: 17px;
        font-size: 1rem;
        text-align: center;
        
    }

.mission-list li i {
        color: #07823e;
        margin-right: 10px;
    }
    .vision-card {
    background: linear-gradient(110deg, #d9f5df, #c0ebcc);
    border: 1px solid #9bd9aa;
    border-radius: 16px;
    padding: 22px;
    margin-top: 20px;
    text-align: center;
    }
    .vision-icon {
        font-size: 4rem;
        text-align: center;
    }

    .vision-card h4 {
        color: #07552d;
        font-weight: bold;
    }
    .btn-about {
        background: #07552d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 22px;
    }

    .btn-about:hover {
        background: #034020;
        color: white;
    }

    @media (max-width: 768px) {
        .about-hero {
            padding: 22px;
        }

        .about-hero h1 {
            font-size: 2rem;
        }

        .hero-icon {
            font-size: 4rem;
            margin-top: 15px;
        }
    }
.vision-photo {
    width: 100%;
    height: 200px;
    object-fit: cover;
    object-position: center;
    border-radius: 12px;
    border: 2px solid #9bd9aa;
    display: block;
}

    .vision-card {
        background: linear-gradient(110deg, #d9f5df, #c0ebcc);
        border: 1px solid #9bd9aa;
        border-radius: 16px;
        padding: 22px;
        margin-top: 20px;
        text-align: center;
    }

    .vision-card h4 {
        color: #07552d;
        font-weight: bold;
        margin-bottom: 12px;
    }
    .vision-card p {
        color: #17452e;
        font-size: 1rem;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .vision-photo {
            height: 220px;
            margin-bottom: 10px;
        }
    }
    .dekan-photo {
    width: 100%;
    height: 220px;
    object-fit: cover;
    object-position: center;
    border-radius: 12px;
    border: 2px solid #9bd9aa;
    display: block;
}
</style>

<section class="container-fluid py-3 about-page">

    
    <div class="about-hero">
        <div class="row justify-content-center align-items-center">

            <div class="col-12 text-center">

                <h1>Tentang Kami</h1>

                <h5 class="fw-bold mt-3">
                    <?= $title; ?>
                </h5>

                <p class="mt-3">
                    Fakultas Teknik merupakan tempat untuk belajar,
                    mengembangkan pengetahuan, dan meningkatkan
                    keterampilan di bidang teknologi. Melalui pendidikan
                    dan pengalaman, fakultas ini berupaya mencetak
                    generasi yang kreatif, berkompeten, serta mampu
                    memberikan manfaat bagi masyarakat.
                </p>

        <div
                    style="width: 110px; height: 6px; background: #08783d;
                    border-radius: 10px; margin: 0 auto;">
                </div>

            </div>

        </div>
    </div>

    <div class="row g-3">

        <div class="col-lg-7">

            <div class="about-card">

                <div class="about-card-header">
                    <i class="bi bi-building me-2"></i>
                    Profil Fakultas
                </div>

                <div class="about-card-body">

                    <div class="row align-items-center">

                        <div class="col-md-4">
                            <img
                                src="pages/gambar/dekanfakultasteknik.png"
                                alt="Dekan Fakultas Teknik"
                                class="dekan-photo"
                            >
                        </div>

                        <div class="col-md-8 faculty-info">

                            <p class="mb-1">
                                <strong>Universitas</strong> :
                                Universitas Islam Madura
                            </p>

                            <p class="mb-1">
                                <strong>Alamat</strong> :
                                Jl. Raya Pettet, Pamekasan, Madura
                            </p>

                            <p class="mb-1">
                                <strong>Fakultas</strong> :
                                Teknik
                            </p>

                        

                        </div>

                    </div>

                </div>

            </div>

        </div>
        <div class="col-lg-5">

            <div class="about-card">

                <div class="about-card-header">
                    <i class="bi bi-bullseye me-2"></i>
                    Misi
                </div>

                <div class="about-card-body">

                    <ul class="mission-list">

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mempelajari dan menerapkan ilmu pemrograman web.
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Mengembangkan keterampilan menggunakan PHP dan MySQL.
                        </li>

                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            Membangun website yang sederhana, menarik, dan bermanfaat.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>
<div class="vision-card">

    <div class="row align-items-center g-3">
        <div class="col-md-4">
            <img src="pages/gambar/foto%20perkuliahan.png"
            alt="Foto perkuliahan"
            class="vision-photo">
        </div>
        <div class="col-md-8 text-center">

            <h4>Visi</h4>

            <p class="mb-0">
                Menjadi pribadi yang terus belajar, berkembang,
                dan memiliki kemampuan dalam bidang teknologi
                informasi sehingga dapat membanggakan kedua orang tua
                serta memberikan manfaat bagi orang lain.
            </p>

        </div>

    </div>

</div>
    <div class="text-center mt-4">

        <a href="index.php?page=home" class="btn btn-about">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali ke Home
        </a>

    </div>

</section>

    