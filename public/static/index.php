<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>AesisLABS | Laboratoire à idées</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" media="all">
    <link href="css/themify-icons.css" rel="stylesheet" type="text/css" media="all"/>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all"/>
    <link href="css/flexslider.css" rel="stylesheet" type="text/css" media="all"/>
    <link href="css/theme-gunmetal.css" rel="stylesheet" type="text/css" media="all"/>
    <link href="css/custom.css" rel="stylesheet" type="text/css" media="all"/>
    <link href='https://fonts.googleapis.com/css?family=Lato:300,400%7CRaleway:100,400,300,500,600,700%7COpen+Sans:400,500,600'
          rel='stylesheet' type='text/css'>
</head>
<body class="scroll-assist">

<div class="nav-container">
    <nav>
        <div class="nav-bar text-center">
            <div class="col-md-2 col-md-push-5 col-sm-12 text-center">
                <a href="#intro">
                    <img alt="logo" class="image-xxs" src="img/logo_noir.png">
                </a>
            </div>

            <div class="col-sm-12 col-md-5 col-md-pull-2 overflow-hidden-xs">
                <ul class="menu inline-block pull-right">
                    <li><a href="#audit-digital" class="inner-link" target="_self">Audit<br></a></li>
                    <li><a href="#consulting" class="inner-link" target="_self">Consulting</a></li>
                    <li><a href="#ondemand-cto" class="inner-link" target="_self">ON-demand CTO</a></li>
                    <li><a href="#dveloppement-web" class="inner-link" target="_self">Développement</a></li>
                </ul>
            </div>

            <div class="col-sm-12 col-md-5 pb-xs-24">
                <ul class="menu">
                    <li><a href="#outils-pour-dveloppeurs" class="inner-link" target="_self">Outils</a></li>
                    <li><a href="#maintenance" class="inner-link" target="_self">Maintenance</a></li>
                    <li><a href="#digitourism" class="inner-link" target="_self">Digitourism</a></li>
                </ul>
            </div>
        </div>

        <div class="module widget-handle mobile-toggle right visible-sm visible-xs absolute-xs">
            <i class="ti-menu"></i>
        </div>
    </nav>
</div>

<div class="main-container">


    <a id="intro" class="in-page-link"></a>

    <section class="cover fullscreen image-slider slider-arrow-controls controls-inside parallax">
        <ul class="slides">
            <li class="overlay image-bg">
                <div class="background-image-holder">
                    <img alt="image" class="background-image" src="img/app2.jpg">
                </div>
                <div class="container v-align-transform">
                    <div class="row text-center">
                        <div class="col-md-offset-3 col-sm-8 col-sm-offset-2 col-md-6 text-center">
                            <img alt="Logo" class="image-small mb8" src="img/logo_blanc.png">
                            <h6 class="uppercase mb32"><br>Le laboratoire à idées</h6>
                            <p class="text-justify mb0 lead">
                                Nous inventons pour vous des solutions à vos problèmes. Nous vous accompagnons dans
                                votre quête d'excellence digitale et mettons à disposition plus de 15 ans d'expérience
                                dans le développement et la mise en place de solutions web de haute qualité.<br><br>Que
                                vous soyez acteur du monde digital ou simple utilisateur, nous avons pour vous des idées
                                qui vous rendrons plus efficace !</p>
                        </div>
                    </div>

                </div>

            </li>
        </ul>
    </section>
    <a id="audit-digital" class="in-page-link"></a>

    <section class="image-square right bg-dark">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/audit.jpg">
            </div>
        </div>
        <div class="col-md-6 content">
            <h3>Audit digital</h3>
            <p class="mb0 lead">Nous analysons votre environnement logiciel: quelles sont les applications utilisées ? Quels
                sont vos processus de travail ? Qui est responsable de quelle action ?
                <br>
                <br>Nous élaborons ensuite un rapport avec des propositions d'améliorations: nouveaux logiciels plus
                adaptés, développements personnalisés destinés à automatiser les tâches, nouvelles stratégies,
                optimisations des processus.
                <br>
                <br>Nous mettons notre expérience à disposition pour vous permettre de vous focaliser sur ce qui compte
                vraiment: votre corps de métier.</p>
        </div>
    </section>
    <a id="consulting" class="in-page-link"></a>

    <section class="image-square left">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/consulting.jpg">
            </div>
        </div>
        <div class="col-md-6 col-md-offset-1 content">
            <h3>Consulting</h3>
            <p class="mb0 lead">Vous souhaitez faire évoluer votre environnement digital ?
                <br>Vous avez décidé de changer de plateforme ou de logiciel ?
                <br>Vous souhaitez combler un vide dans votre processus de travail mais ne savez pas par où commencer ?
                <br>
                <br>Nous vous proposons du consulting sur mesure et vous accompagnons dans tout le processus: de la
                sélection à la mise en service. Nous analysons pour vous les produits existants et proposons des
                développements si nous ne trouvons pas l'outli parfait !</p>
        </div>
    </section>
    <a id="ondemand-cto" class="in-page-link"></a>

    <section class="image-square right bg-dark">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/passion.jpg">
            </div>
        </div>
        <div class="col-md-6 content">
            <h3>On-demand CTO</h3>
            <p class="mb0 lead">Vous faites parties, comme nous, du monde digital ? Vous avez des défis techniques à relever
                sur un projet ? Vous souhaitez bénéficier de plus de 15 ans d'expérience dans la gestion et la mise en
                place de projets de toutes tailles ?
                <br>
                <br>Nous serons votre "CTO" (Chief Technical Officer) pour une partie ou pour un projet complet. Nous
                collaborerons avec vous pour que vous atteigniez vos objectifs plus facilement: planning, roadmap,
                architecture logicielle, sécurité, protection des données, outils de gestion, etc.
                <br>
                <br>Nous pouvons également faire l'interface avec vos partenaires pour vous aider à mieux définir vos
                besoins.</p>
        </div>
    </section>
    <a id="dveloppement-web" class="in-page-link"></a>

    <section class="image-square left">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/dev.jpg">
            </div>
        </div>
        <div class="col-md-6 col-md-offset-1 content">
            <h3>Développement WEB</h3>
            <p class="mb0 lead">Vous souhaitez vous moderniser au travers d'un site "vitrine" dernier cri ?
                <br>Vous souhaitez mettre en vente vos produits via une plateforme de e-commerce performante et
                attrayante ?
                <br>Vous souhaitez améliorer vos processus de travail au moyen de développements spécialisés ?
                <br>Vous souhaitez faire interagir et automatiser des outils existants ?
                <br>
                <br>Nous sommes là pour vous proposer des projets clé-en-main modernes, à la pointe de l'innovation et
                faciles d'accès.</p>
        </div>
    </section>

    <a id="outils-pour-dveloppeurs" class="in-page-link"></a>
    <section class="image-square right bg-dark">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/outils.jpg">
            </div>
        </div>
        <div class="col-md-6 content">
            <h3>Solutions et accompagnement pour développeurs</h3>
            <p class="mb0 lead">Le monde du développement web change de manière particulièrement rapide: les outils et les
                technologies évoluent et vous vous devez de rester à la pointe pour proposer à vos clients un service de
                qualité.
                <br>C'est pour cette raison que nous mettons à votre disposition notre expérience dans ce domaine en
                vous proposant de mettre en place des processus de travail qui vous permettrons d'augmenter la qualité
                de vos produits digitaux.
                <br>Spécialistes du framework Symfony depuis 2015, nous vous accompagnons dans l'optimisation de vos
                projets.
                <br>Nous proposons également des environnement de développement multi-plateformes destinés à permettre
                une meilleure collaboration entre développeurs.
                <br>Nous vous conseillons également sur vos choix de technologies et d'architecture.
                <br>Enfin, nous vous offrons une assistance dans l'optimisation des performances de vos projets ainsi
                que pour trouver des solutions aux problèmes que vous rencontrez.&nbsp;</p>
        </div>
    </section>

    <a id="maintenance" class="in-page-link"></a>
    <section class="image-square left">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/maintenance.jpg">
            </div>
        </div>
        <div class="col-md-6 col-md-offset-1 content">
            <h3>Maintenance et reprise de sites existants</h3>
            <p class="mb0 lead">Nous n'avons pas pour vocation de faire réaliser des projets à nos clients si ceux-ci ne sont
                pas nécessaire.<br>Vous êtes satisfaits de votre site ou application actuel mais souhaitez changer
                d'intervenant et trouver quelqu'un qui sera à votre écoute et qui collaborera mieux avec vous ?<br>Nous
                vous proposons un contrat de maintenance qui comprend tout ce dont vous avez besoin pour continuer à
                profiter de votre développement sans tous les soucis qui l'accompagnent:<br>- hébergement<br>- mises à
                jour&nbsp;<br>- monitoring<br>- certificats de sécurité<br>- interventions urgentes<br>Ce pack vous
                permettra de ne plus vous en soucier, tout en étant régulièrement en contact avec nous afin de faire
                évoluer vos outils. De plus, la signature d'un contrat de maintenance vous fait bénéficier d'une
                réduction sur les projets de développement d'évolutions !&nbsp;</p>
        </div>
    </section>

    <a id="digitourism" class="in-page-link"></a>
    <section class="image-square right bg-dark">
        <div class="col-md-6 image">
            <div class="background-image-holder">
                <img alt="image" class="background-image" src="img/valais.jpg">
            </div>
        </div>
        <div class="col-md-6 col-md-offset-1 content">
            <h3>Accrédité Digitourism</h3>
            <p class="mb0 lead">
                Vous proposez des services dans le monde du tourisme en Valais ?<br>Grâce à <a
                    href="https://digitourism.ch" target="_blank">Digitourism</a>, vous pourrez bénéficier d'une aide
                financière jusqu'à CHF 4000.- en travaillant avec AesisLABS !<br><br>N'hésitez-pas à nous contacter et à
                visiter le <a href="https://digitourism.ch" target="_blank">site de Digitourism</a> pour en apprendre
                d'avantage.</p>
            <img class="mt32" src="img/logos/digitourism.png">
        </div>
    </section>

    <a id="nos-clients" class="in-page-link"></a>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <h4 class="uppercase mb64 mb-xs-40">Nos clients</h4>
                </div>
            </div>

            <div class="row">
                <div class="logo-carousel">
                    <ul class="slides">
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/4vallees.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/bodega.jpg">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/bourgeoisie.jpg">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/biblio.svg">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/flash.jpg">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/FVSgroup.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/kleap.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/martigny-combe.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/ser.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/piscine_monthey.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/iomedia.svg">
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

    </section>

    <a id="nos-specialisations" class="in-page-link"></a>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <h4 class="uppercase mb64 mb-xs-40">Nos spécialisations</h4>
                </div>
            </div>

            <div class="row">
                <div class="logo-carousel">
                    <ul class="slides">
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/symfony.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/skidata.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/six.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/docker.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/next.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/react.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/nuxt.png">
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <img alt="Logo" src="img/logos/vuejs.png">
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

    </section>

    <a id="nous-contacter" class="in-page-link"></a>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-5">
                    <h4 class="uppercase">Nous contacter</h4>
                    <p>N'hésitez pas à nous contacter, nous nous ferons un plaisir de vous répondre et de planifier avec
                        vous une rencontre afin de déterminer comment nous pourrons collaborer et réaliser de belles
                        choses ensembles.</p>
                    <hr>
                    <p>
                        Route des Châtaigniers 14B<br> 1868 Collombey, Valais, Suisse
                    </p>
                    <hr>
                    <p>
                        <strong>E:</strong> <a href="mailto:info@aesislabs.com">info@aesislabs.com</a>
                        <br>
                        <strong>P:</strong> <a href="tel:0041764617751">+41 (0)76/461.77.51</a>
                        <br>
                    </p>
                </div>
                <div class="col-sm-6 col-md-5 col-md-offset-1">
                    <?php
                    $posted = isset($_POST['name']) || isset($_POST['email']) || isset($_POST['message']);
                    if ($posted) {
                        $name = htmlspecialchars(stripslashes(trim($_POST['name'])));
                        $email = htmlspecialchars(stripslashes(trim($_POST['email'])));
                        $message = htmlspecialchars(stripslashes(trim($_POST['message'])));

                        if (empty($name)) {
                            $name_error = 'Nom invalide';
                        }

                        if (!preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,8}$/", $email)) {
                            $email_error = 'E-mail invalide';
                        }

                        if (strlen($message) === 0) {
                            $message_error = 'Vous devez indiquer un message';
                        }
                    }
                    ?>
                    <form class="form-email" action="/#contact" method="POST">
                        <input type="text" class="validate-required" name="name" placeholder="Votre nom">
                        <p><?php if (isset($name_error)) {
                            echo $name_error;
                           } ?></p>
                        <input type="text" class="validate-required validate-email" name="email"
                               placeholder="Votre adresse e-mail">
                        <p><?php if (isset($email_error)) {
                            echo $email_error;
                           } ?></p>
                        <textarea class="validate-required" name="message" rows="4" placeholder="Message"></textarea>
                        <p><?php if (isset($message_error)) {
                            echo $message_error;
                           } ?></p>
                        <button type="submit">Envoyer le message</button>
                        <?php
                        if ($posted && !isset($name_error) && !isset($email_error) && !isset($message_error)) {
                            $mail = new PHPMailer(false);                              // Passing `true` enables exceptions

                            try {
                                //Server settings
                                $mail->isSMTP();                                      // Set mailer to use SMTP
                                $mail->Host = 'mail.infomaniak.com';  // Specify main and backup SMTP servers
                                $mail->SMTPAuth = true;                               // Enable SMTP authentication
                                $mail->Username = 'info@aesislabs.com';                 // SMTP username
                                $mail->Password = 'XJ49bu24$37!';                           // SMTP password
                                $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
                                $mail->Port = 587;                                    // TCP port to connect to
                                $mail->CharSet = 'utf-8';

                                //Recipients
                                $mail->setFrom('info@aesislabs.com', 'Aesis Labs');
                                $mail->addAddress('info@aesislabs.com');

                                //Content
                                $mail->isHTML(true);                                  // Set email format to HTML
                                $mail->Subject = 'Aesislabs: formulaire de contact';
                                $mail->Body    = " Nom: $name<br><br> E-mail: $email<br><br> Message:<br><br> $message";

                                $mail->send();
                                echo '<p style="color: green">Message envoyé ! Merci.</p>';
                            } catch (Exception $e) {
                                echo '<p>Une erreur est survenue: ', $mail->ErrorInfo,'.</p>';
                            }
                        }
                        ?>
                    </form>
                </div>
            </div>

        </div>

    </section>
    <footer class="footer-2 bg-dark text-center-xs">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <a href="#"><img class="image-xxs fade-half" alt="Pic" src="img/logo_blanc.png"></a>
                </div>

                <div class="col-sm-4 text-center">
                            <span class="fade-half">
                                © Copyright 2022 | AesisLABS</span>
                </div>

                <div class="col-sm-4 text-right text-center-xs">
                    <ul class="list-inline social-list">
                        <li>
                            <a href="https://www.linkedin.com/company/aesislabs/about" target="_blank">
                                <i class="ti ti-linkedin"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>


<script src="js/jquery.min.js"></script>
<script src="js/smooth-scroll.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/flexslider.min.js"></script>
<script src="js/parallax.js"></script>
<script src="js/scripts.js"></script>
</body>
</html>
                