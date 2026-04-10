<?php
$titulo_pagina = "Bem-vindo ao nosso website";
$descricao_pagina = "Somos uma empresa de terceirização de serviços de contabilidade, constituída por profissionais com larga experiência nas áreas em que atuamos: Contábil - Tributária - Fiscal e Trabalhista.";
$index = true;
?>
<?php include_once('header.php'); ?>

<section class="bkg">
    <div class="position-relative py-10">
        <div class="bloco"><img src="assets/imgs/i1.jpg" alt=""></div>
        <div class="container"> 
            <div class="row">
                <div class="col-lg-6">
                    <p class="mb-0"><strong>Conheça nossa</strong></p>
                    <h2 class="borda-baixo cor-c2 font-weight-800">EMPRESA</h2>
                    
                    <p>Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.</p>

                    <p>Efetuamos um diagnóstico sobre as atividades e as rotinas da empresa, em busca de uma melhor performance na utilização de artifícios legais para redução de carga tributária (Planejamento Tributário).</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bkg-verde">
        <div class="container py-8">
            <h2 class="text-align-center mb-5 cor"> Alguns Serviços </h2>
            <div class="owl-cliente owl-carousel owl-theme">
                <!-- 1 -->
                <div class="my-2 text-align-center">
                    <div class="box bkg-bs p-2">
                        <i class="fas fa-comments-dollar fa-3x cor-c2"></i>
                        <h4 class="my-2"> Área <span class="d-block">Contábil</span> </h4>
                        <p> Assessoria de um regime mais adequado para sua empresa através da visão dos custos e fluxo de caixa. </p>
                    </div>
                    <a href="servicos.php" target="_self" rel="noopener noreferrer" class="bt bt-b2 mt-4 font-weight-800"> Saiba Mais </a>
                </div>
                <!-- 2 -->
                <div class="my-2 text-align-center">
                    <div class="box bkg-bs p-2">
                        <i class="fas fa-file-alt fa-3x cor-c2"></i>
                        <h4 class="my-2"> Obrigações <span class="d-block">Trabalhistas</span> </h4>
                        <p> Área de relações trabalhistas, previdências, contamos com profissionais capacitados e treinados. </p>
                    </div>
                    <a href="servicos.php" target="_self" rel="noopener noreferrer" class="bt bt-b2 mt-4 font-weight-800"> Saiba Mais </a>
                </div>
                <!-- 3 -->
                <div class="my-2 text-align-center">
                    <div class="box bkg-bs p-2">
                        <i class="fas fa-chart-line fa-3x cor-c2"></i>
                        <h4 class="my-2"> Assessoria <span class="d-block">Empresarial</span> </h4>
                        <p> Fornecendo todas as informações e suporte técnico aos departamentos já existente na empresa. </p>
                    </div>
                    <a href="servicos.php" target="_self" rel="noopener noreferrer" class="bt bt-b2 mt-4 font-weight-800"> Saiba Mais </a>
                </div>
                <!-- 4 -->
                <div class="my-2 text-align-center">
                    <div class="box bkg-bs p-2">
                        <i class="fas fa-file-signature fa-3x cor-c2"></i>
                        <h4 class="my-2"> Departamento <span class="d-block">Fiscal</span> </h4>
                        <p> Realizamos escrituração dos documentos fiscais a apuraçãos dos impostos e obrigações. </p>
                    </div>
                    <a href="servicos.php" target="_self" rel="noopener noreferrer" class="bt bt-b2 mt-4 font-weight-800"> Saiba Mais </a>
                </div>
            </div>
        </div>
    </div>

    <div class="position-relative py-10">
        <div class="bloco2"><img src="assets/imgs/i2.jpg" alt=""></div>
        <div class="container"> 
            <div class="row justify-content-end">
                <div class="col-lg-6 text-align-left">
                    <p class="mb-0"><strong>Conheça nossos</strong></p>
                    <h2 class="borda-baixo cor-c2 font-weight-800">PRINCÍPIOS</h2>
                    <div class="owl-slogan owl-carousel owl-theme">

                        <p> <span class="font-weight-800" style="font-size:18px">Nossa Missão</span><br><br>
                        Entendemos que os serviços contábeis são uma importante ferramenta para o bom funcionamento das empresas e indispensável para o crescimento e desenvolvimento delas. Por isso, queremos potencializar, por meio do serviço contábil de qualidade, transparência, suporte e rapidez, os negócios de nossos clientes.</p>

                        <p> <span class="font-weight-800" style="font-size:18px">Nossa Visão</span><br><br>
                        Queremos ser reconhecidos por aquilo que prometemos em qualidade de serviços contábeis, sempre almejando a melhoria contínua e empenho para entregar serviços de altíssima qualidade aos nossos clientes. Buscamos oferecer sempre apoio presente e trabalho eficaz a todos aqueles que são nossos parceiros, gerando valor para suas empresas.</p>

                        <p> <span class="font-weight-800" style="font-size:18px">Nossos Valores</span><br><br>
                        Prezamos sempre por ética, respeito e compromisso com nossos clientes e com os princípios que norteiam a contabilidade. Estamos, também, visando a humanização de nossos serviços e qualidade em nossas ações para as empresas que nos contratam.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-10 text-align-center">
        <h2 class="maintitle mt-0 cor-c2">
            Venha para o <?= "$escritorio"; ?>
            <small class="d-block font-weight-300" style="font-size: 20px;">Escolha o <?= "$escritorio"; ?> e dê adeus às preocupações com contabilidade.</small>
        </h2>
        <div class="row my-8">
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola position-relative"><p class="bola m-auto font-weight-800">1</p></div>
                <p class="px-2">Inicie o cadastro enviando seus documentos</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-2 position-relative"><p class="bola m-auto font-weight-800">2</p></div>
                <p class="px-2">Entraremos em contato e analisaremos qual a sua necessidade</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-2 position-relative"><p class="bola m-auto font-weight-800">3</p></div>
                <p class="px-2">Nós fazemos a transferência contábil com o seu contador para você!</p>
            </div>
            <div class="col-md-3 p-0 text-align-center">
                <div class="box-bola box-bola-3 position-relative"><i class="fas fa-check fa-fw bola m-auto"></i></div>
                <p class="px-2">Pronto! Sua empresa sempre em dia e com uma contabilidade completa.</p>
            </div>
        </div>
        <a href="<?= $whatsapp_link ?>" class="bt bt-b2v mt-0 font-weight-800" target="_blank">Fale conosco</a>
    </div>

    <div class="bkg-b1">
        <div class="container py-8">
            <div class="row cor">
                <div class="col-lg-6">
                    <h3>Você está procurando um <br> <span class="font-weight-800" style="font-size:32px">Consultor de planos de negócios</span></h3>

                    <p class="font-weight-600" style="font-size:17px">Teremos prazer em conhecê-lo e entender sobre seus negócios, agende uma sessão de estratégia para sua empresa agora mesmo.</p>
                </div>

                <div class="col-lg-3">
                    <h3>Contato <br> <span class="font-weight-800" style="font-size:32px">WhatsApp</span></h3>

                    <p class="font-weight-600" style="font-size:17px"><a href="<?= $whatsapp_link ?>" target="_blank"><?= $whatsapp ?></a></p>
                </div>

                <div class="col-lg-3">
                    <h3>Suporte <br> <span class="font-weight-800" style="font-size:32px">E-mail</span> </h3>

                    <p class="font-weight-600" style="font-size:17px"><a href="mailto:<?= $email ?>" target="_blank" rel="noopener noreferrer"><?= $email ?></a> </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bkg-verde mt-10">
        <div class="container text-align-center">
            <h2 class="cor pt-4">Nossas <span class="borda-baixo2">Notícias Empresariais</span></h2>

            <p class="font-weight-400 py-2 cor">Acompanhe em nosso site as últimas e principais notícias sobre contabilidade e negócios. <br> Entrevistas, análises, destaques, opiniões e muito mais.</p>
        </div>

        <div class="container">
            <div class="row">
                <?php $dados = get_materias('https://sitecontabil.com.br/json/?db=sc_noticias&limite=4'); ?>
                <?php foreach($dados as $item): ?>
                <div class="col-lg col-md-6 d-flex my-1">
                    <div class="box d-flex flex-column justify-content-between p-2">
                        <div class="">
                            <h5 class="mb-2 cor-c2"> <?= limitar_texto($item->titulo, 150)?> </h5>
                            <p class="m-0"> <i class="far fa-clock fa-fw"></i> [<strong><?= mostra_data($item->pubdate, '%d de %B de %Y'); ?></strong>] </p>
                        </div>
                        <p class="text-align-left"> <?= limitar_texto(strip_tags(html_entity_decode($item->texto)), 150); ?> </p>
                        <a class="bt bt-b2w mx-2" href="noticias-ler.php?id=<?= $item->id ?>">Leia na integra</a>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <div class="text-align-center">
                <a class="bt bt-b2 my-6" href="noticias.php" target="_self"> Confira nossas notícias </a>
            </div>
        </div>
    </div>
</section>

<?php include_once('footer.php'); ?>
