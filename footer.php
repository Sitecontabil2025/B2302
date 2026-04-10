<footer class="bkg">

    <div class="background-light py-10">
        <div class="container"> <a id="form"></a>
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="bkg-b2 cor p-2 p-lg-6 text-align-justify text-align-lg-left d-flex flex-column align-items-start" style="border-radius: 4px;">
                        <h4 class="font-weight-300"> Tem alguma dúvida? </h4>
                        <h2 class="display-4 font-weight-400"> Fale <span class="cor-c1 font-weight-600">conosco agora </span></h2>
                        <p class="m-0"> De segunda-feira à sexta-feira das <span class="h5"> 08:00h </span>às <span class="h5">17:00h</span>  </p>
                    </div>
                </div>
                <div class="col-lg">
                    <div class="bkg-b3 p-2 p-lg-6" style="border-radius: 4px;">
                        <h4 class="font-weight-300 mb-1"> Entre em <span class="cor-c2 font-weight-500">contato </span> e faça uma <span class="cor-c2 font-weight-500">parceria </span>de sucesso! </h4>
                        <h2 class="font-weight-300"> Interessado em nossos <span class="cor-c2 font-weight-500"> serviços</span>?</h2> 
                        <?php require_once("contato.php"); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ebook -->
    <!-- <div class="container pt-10 pb-10 pb-md-0">
        <div class="row align-items-center">
            <div class="col-lg">
                <img src="assets/imgs/h4.png" alt="" width="100%" height="350px" style="object-fit: contain;">
            </div>
            <div class="col-lg-7">
                <h3 class="mb-1 font-weight-400"> Baixe <strong> gratuitamente </strong> nossos materiais exclusivos! </h3>
                <h2 class="cor-c2 mb-4"> Cadastre-se e receba nossos materiais</h2>
                
                <h5 class="font-weight-400 mb-1 mt-2"> Em nossa empresa, sempre nos preocupamos em atender todas suas <span class="cor-c2 font-weight-600">necessidades</span> </h5>
                <a href="ebook" target="_blank" class="bt bt-b2 my-1 text-transform-uppercase">Acesse nossos materiais</a>
            </div>
        </div>
    </div> -->

    <div class="position-relative bkg-b1 canto">
        <!-- newsletter -->
        <!-- <div class="container rectangle p-4">
            <div class="row">
                <div class="col-lg d-flex flex-column justify-content-center">
                    <h3 class="mb-1 font-weight-400"> Cadastre  <strong>  seu email  </strong> e receba</h3>
                    <h2 class="mb-0"> Nossas <strong>Newsletters</strong></h2>
                </div>
                <div class="col-lg-7 d-flex flex-column justify-content-center">
                    <h5 class="font-weight-400 mb-1 mt-2"> Fique atento as novidades do mundo empresarial! </h5>
                    <form class="ebook width-100" name="" action="/newsletter/cadastro/index.php" method="post" target="_blank">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="d-flex flex-grow-1 ebook-borda">
                                <i class="ebook-icone fas fa-user-check"></i>
                                <input type="text" name="nome_user" placeholder="Digite seu nome" required="">
                            </div>
                            <div class="d-flex flex-grow-1 ebook-borda">
                                <i class="ebook-icone fas fa-envelope-open"></i>
                                <input type="email" name="email_user" placeholder="Digite seu email" required="">
                            </div>
                        </div>
                        <div>
                            <button class="bt bt-b1 my-1 text-transform-uppercase" name="send" type="submit"> <i class="fas fa-check"></i> Cadastrar </button>
                            <button class="bt bt-b1 my-1 text-transform-uppercase" name="reset" type="reset"> <i class="fas fa-times"></i> Limpar </button>
                        </div>
                    </form>
                    <p class="m-0"> <small> <em> *Suas informações não serão utilizadas para envio de qualquer tipo de mensagem de SPAM. </em> </small></p>
                </div>
            </div>
        </div> -->

        <div class="container py-5">
            <div class="row cor align-items-center justify-content-center">
                <div class="col-lg-3 logo">
                    <img class="m-0" src="assets/imgs/logo.png" alt="">
                </div>
                <div class="col-lg-auto">
                    <div class="linha-vertical"></div>
                </div>
                <div class="col-lg-3">
                    <p class="m-0">Venha fazer uma parceria de sucesso! Encontre em nossa empresa tudo o que precisa.</p>
                </div>
            </div>
            <div class="row mt-4 cor justify-content-center align-items-lg-center">
                <div class="col-lg-3 text-align-lg-right">
                    <p class="m-0" > <i class="fas fa-map-marker-alt"></i> <?= $endereco ?> <br> <?= $bairro ?> - <?= $cidade ?> <br> <?= $cep ?> </p>
                </div>
                <div class="col-lg-3 text-align-lg-center">
                    <p class="m-0"><i class="fas fa-phone"></i> <?= $telefone ?> </p>
                    <a class="m-0" href="<?= $whatsapp_link ?>" target="_blank"> <i class="fab fa-whatsapp"></i> <?= $whatsapp ?> </a>
                </div>
                <div class="col-lg-3">
                    <a class="m-0" href="mailto:<?= $email ?>"> <i class="fas fa-envelope"></i> <?= $email ?> </a>
                    <p class="m-0"> <i class="fas fa-user"></i> <?= $crc ?></p>
                </div>
            </div>

            <div class="d-flex justify-content-center align-items-center mt-3">
                <a class="redes" href="<?= $facebook ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a class="redes" href="<?= $twitter ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a class="redes" href="<?= $instagram ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a class="redes" href="<?= $linkedin ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <div class="bkg-b2">
        <div class="container py-1">
            <p class="m-0 cor text-align-center" style="font-size:18px">Copyright <i class="far fa-copyright"></i> 2023 <strong><?= $escritorio ?></strong> | Desenvolvido por <strong> <a href="https://sitecontabil.com.br/" target="_blank">Sitecontabil</a></strong></p>
        </div>
    </div>

</footer>

<!-- Arquivos JS -->
<!-- <script src="assets/js/jquery.min.js"></script> -->
<script src="assets/js/jquery.mask.js"></script>
<script src="assets/js/cycle2.js"></script>
<script src="assets/js/cycle2.tile.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script data-consent="necessary" data-src="assets/js/scripts.js"></script>

<script src="assets/js/cookie.min.js"></script>
</body>
</html>

