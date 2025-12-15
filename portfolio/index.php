<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="website icon" href="logo.jpeg">
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-solid.css">
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-regular.css">
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/sharp-light.css">
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/duotone.css" />
  <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.1/css/brands.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>portfolio</title>
</head>

<body class="bg-dark text-light">
  <nav class="navbar navbar-expand-lg ">
    <img src="../logo2.png" class="img-fluid" alt="Logo" id="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" id="btnNav"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link  text-center mx-4 fw-bold text-light" href="#">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link  text-center mx-4 fw-bold text-light" href="#Experiences">Expériences</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-center mx-4 fw-bold text-light" href="#Projets">Projets</a>
        </li>
        <li class="nav-item">
          <a class="nav-link  text-center mx-4 fw-bold text-light" href="#contant">Contant</a>
        </li>
      </ul>
    </div>
    <div class="btn btn-outline-light" id="theme"><i class="fa-regular fa-sun"></i></div>
  </nav>
  <hr>
  <?php
    if (isset($_GET['error']) && $_GET['error'] == 1) {
        echo '<div class="alert alert-danger text-center" role="alert">
                Erreur d\'envoi de l\'email. Veuillez réessayer.
              </div>';
    }
    if (isset($_GET['send']) && $_GET['send'] == 1) {
        echo '<div class="alert alert-success text-center" role="alert">
                Votre message a été envoyé avec succès !
              </div>';
    }
  ?>
  <section class="mt-5 mb-5">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h1 id="salut">Salut,je suis KHATIB <span class="color">Najat</span></h1>
          <p id="typewriter"></p>
          <p id="desc">Stagiaire en développement digital et diplômée d'une licence professionnelle en son, je combine
            compétences techniques et sens créatif pour créer des solutions numériques efficaces et innovantes.</p>
        </div>
        <div class="col-md-6">
          <img src="../profil.jpeg" alt="" class="img-fluid" id="profil">
        </div>
      </div>
    </div>
  </section>
  <section class="mt-5">
    <div class="container-fluid mt-5 text-center" id="Experiences">
      <div class="text-center">
        <h1>Expérience <span class="color">professionnelle</span></h1>
        <p>Mon parcours professionnel, à travers différents rôles et entreprises, m’a permis d’acquérir une solide
          expérience dans les technologies modernes de développement web ainsi que dans le domaine de l’audiovisuel,
          avec une spécialisation dans le son.</p>
      </div>
      <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../html.png" class="card-img-top" alt="html">
            <div class="card-body">
              <p class="card-text fw-bold text-center">HTML</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 100%">100%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../css-3.png" class="card-img-top" alt=css">
            <div class="card-body">
              <p class="card-text fw-bold text-center">CSS</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 95%">95%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../js.png" class="card-img-top" alt="JavaScript">
            <div class="card-body">
              <p class="card-text fw-bold text-center">JavaScript</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 71%">71%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../php.png" class="card-img-top" alt="php">
            <div class="card-body">
              <p class="card-text fw-bold text-center">PHP</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 80%">80%</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-5">
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../mysql.png" class="card-img-top" alt="mysql">
            <div class="card-body">
              <p class="card-text fw-bold text-center">MySQL</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 75%">75%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../react.png" class="card-img-top" alt=react">
            <div class="card-body">
              <p class="card-text fw-bold text-center">REACT</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 40%">40%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../python.jpeg" class="card-img-top" alt="pyton">
            <div class="card-body">
              <p class="card-text fw-bold text-center">PYTON</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 85%">85%</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../adobe-audition.png" class="card-img-top" alt="adobe-audition">
            <div class="card-body">
              <p class="card-text fw-bold text-center">ADOBE AUDITION</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 68%">68%</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-5">
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card">
            <img src="../premiere-pro.png" class="card-img-top" alt="premiere-pro">
            <div class="card-body">
              <p class="card-text fw-bold text-center">ADOBE PREMIERE PRO</p>
              <div class="progress" role="progressbar">
                <div class="progress-bar" style="width: 45%">45%</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </section>
  <section class="py-5">
    <div class="container">
      <h1 class="text-center mb-5" id="Projets"><span class="color">Projets</span> personnels</h1>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <img class="card-img-top" src="khota.jpeg" alt="projet image">
            <div class="card-body d-flex flex-column mx-3">
              <h5 class="card-title text-center">على خطى الرحمٰن</h5>
              <p class="card-text">
                Ce site est mon premier site statique. Il est conçu pour rappeler les prières quotidiennes, certaines
                invocations, ainsi que proposer la vente de livres.
              </p>
              <div class="d-flex justify-content-center gap-2 my-3">
                <span class="badge bg-info text-dark">HTML</span>
                <span class="badge bg-info text-dark">CSS</span>
                <span class="badge bg-info text-dark">Bootstrap</span>
                <span class="badge bg-info text-dark">JavaScript</span>
              </div>
              <a href="https://k-najat.github.io/projet23/" class="btn btn-outline-primary mt-auto mx-auto">Voir le
                site</a>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <img class="card-img-top" src="book.jpeg" alt="projet image">
            <div class="card-body d-flex flex-column mx-3">
              <h5 class="card-title text-center">ExChange Book</h5>
              <p class="card-text">
                Plateforme permettant d'échanger ou vendre des livres entre étudiants.
              </p>
              <div class="d-flex justify-content-center gap-2 my-3">
                <span class="badge bg-info text-dark">HTML</span>
                <span class="badge bg-info text-dark">CSS</span>
                <span class="badge bg-info text-dark">Bootstrap</span>
                <span class="badge bg-info text-dark">JavaScript</span>
                <span class="badge bg-info text-dark">PHP</span>
                <span class="badge bg-info text-dark">MySQL</span>
              </div>
              <a href="https://najat.infinityfree.me/" class="btn btn-outline-primary mt-auto mx-auto">Voir le site</a>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <video class="card-img-top" controls>
              <source src="yourself.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-center">Card title</h5>
              <p class="card-text">
                Some quick example text to build on the card title and make up the bulk of the card's content.
              </p>
            </div>
          </div>

        </div>

        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <video class="card-img-top" controls>
              <source src="hawil.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-center">Card title</h5>
              <p class="card-text">
                Some quick example text to build on the card title and make up the bulk of the card's content.
              </p>
            </div>
          </div>
        </div>
      </div>
  </section>

  <section>
    <div class="container-fluid mt-5" id="contant">
      <h1 class="text-center mb-5">Contactez <span class="color">moi</span></h1>

      <div class="row">
        <div class="col-md-7 mx-auto">
          <form action="contact.php" method="post">
            <fieldset>
              <legend class="fw-bold">Envoyer moi un message</legend>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="name" class="form-label fw-bold">Nom <span>*</span> :</label>
                  <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="col-md-6 mb-3">
                  <label for="email" class="form-label fw-bold">Email <span>*</span> :</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                </div>
              </div>


              <div class="mb-3">
                <label for="message" class="form-label fw-bold">Message <span>*</span> :</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
              </div>

              <button type="submit" class="btn btn-primary" id="envoyer">Envoyer un message</button>
            </fieldset>
          </form>
        </div>

        <div class="col-md-4 mx-auto text-center p-3">
          <div id="info" class="p-3">
            <h3 class="fw-bold mt-3">Informations de contact</h3>
            <p><i class="fa-solid fa-phone"></i> Téléphone : +212 6 99 51 26 50</p>
            <p><i class="fa-solid fa-envelope"></i> Email : najatkhatib2001@gmail.com</p>
            <p><i class="fa-solid fa-location-dot"></i> Adresse : Tamssena, Maroc</p>
          </div>

          <br>

          <div id="rs" class="p-3">
            <h3 class="fw-bold mt-3">Réseaux sociaux</h3>
            <a href="https://www.linkedin.com/in/najat-khatib-53778a374?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"
              class="mx-2"><i class="fa-brands fa-linkedin fa-2x"></i></a>
            <a href="https://github.com/k-najat" class="mx-2"><i class="fa-brands fa-github fa-2x"></i></a>
            <a href="https://www.instagram.com/n_developpeuse?igsh=MWlyYWR5ZzZkYjh6OA==" class="mx-2"><i
                class="fa-brands fa-instagram fa-2x"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <hr>
  <footer class="fw-bold w-100">
    <div class="row">
      <div class="col-4">
        <img src="../logo2.png" alt="logo" class="">
      </div>
      <div class="col-4">
      </div>
      <div class="col-4">
        <ul>
          <li class="">
            <a class="" href="#">Accueil</a>
          </li>
          <li class="">
            <a class="" href="#Experiences">Expériences</a>
          </li>
          <li class="">
            <a class="" href="#Projets">Projets</a>
          </li>
          <li class="">
            <a class="" href="#contant">Contant</a>
          </li>
        </ul>
      </div>
    </div>
  </footer>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</html>