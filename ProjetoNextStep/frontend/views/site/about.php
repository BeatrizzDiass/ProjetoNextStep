<?php

use yii\helpers\Url;

$this->title = "Sobre Nós";
?>


<!-- About Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                <div class="position-relative h-100">
                    <img class="img-fluid position-absolute w-100 h-100" src="<?= Url::to('@web/img/logo.png') ?>" alt="Logo NextStep"
                         style="object-fit: contain;">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">

                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">Sobre Nós</h6>
                    <h1 class="mb-4">Welcome to <span class="text-primary">NextStep</span></h1>
                    <p class="mb-4">
                        Somos um grupo de estudantes do TeSP em Programação de Sistemas de Informação do Politécnico de Leiria, dedicados ao projeto NextStep – Gestão de uma loja online relativa a sapatilhas. Este trabalho resulta da integração de três disciplinas: Plataformas de Sistemas de Informação (PLATSI), Acesso Móvel a Sistemas de Informação (AMSI) e Serviços e Interoperabilidade de Sistemas (SISIS).
                    </p>
                    <p class="mb-4">
                        Consiste num desenvolvimento de uma loja online de sapatilhas, com funcionalidades de gestão de produtos, clientes e encomendas. O projeto é implementado utilizando tecnologias modernas e boas práticas de desenvolvimento de software, garantindo uma experiência de utilizador intuitiva e eficiente.
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- About End -->


<!-- Team Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h1 class="mb-5">Equipa de desenvolvimento</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="team-item">
                    <div class="overflow-hidden">
                        <img class="img-fluid" src="<?= Url::to('@web/img/perfil_m.png') ?>" alt="">
                    </div>

                    <div class="text-center p-4">
                        <h5 class="mb-0"> Beatriz Dias</h5>
                        <small>2024144618/2241609</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->