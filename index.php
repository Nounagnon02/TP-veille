<?php
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8'));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $telephone = trim(htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8'));
    $niveau = htmlspecialchars($_POST['niveau'] ?? '', ENT_QUOTES, 'UTF-8');
    
    // Validation approfondie
    $errors = [];
    if (empty($nom)) $errors[] = "Le nom est requis";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
    if (empty($telephone)) $errors[] = "Le téléphone est requis";
    if (empty($niveau)) $errors[] = "Le niveau est requis";
    
    if (empty($errors)) {
        $inscription = sprintf(
            "%s | %s | %s | %s | %s\n",
            date('Y-m-d H:i:s'),
            $nom,
            $email,
            $telephone,
            $niveau
        );
        
        if (file_put_contents('inscriptions.txt', $inscription, FILE_APPEND | LOCK_EX)) {
            $message = "✅ Inscription réussie ! Merci <strong>$nom</strong>, nous vous contacterons bientôt à l'adresse <strong>$email</strong>.";
            $messageType = 'success';
        } else {
            $message = "❌ Erreur lors de l'enregistrement. Veuillez réessayer.";
            $messageType = 'error';
        }
    } else {
        $message = "❌ " . implode("<br>", $errors);
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Atelier gratuit pour créer ton premier site web - Semaine du Numérique">
  <title>Atelier Numérique - Créer ton premier site web</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="header-content">
        <div class="badge">🎓 Semaine du Numérique 2026</div>
        <h1>Decouvrez l'univers du Numérique au Bénin.</h1>
        <p class="subtitle">Événement phare du secteur du numérique qui mobilise chaque année, pendant cinq (5) jours, différents acteurs de l’industrie des communications électroniques autour des enjeux de ce secteur transversal</p>
        <a href="#inscription" class="cta-button">S'inscrire gratuitement</a>
      </div>
    </header>

    <section class="fade-in">
      <h2>Découvre l'atelier en vidéo</h2>
      <div class="video-container">
        <div class="video-wrapper">
          <iframe 
            src="https://www.youtube.com/watch?v=J3ewzk-DKac" 
            allowfullscreen
            loading="lazy"
            title="Vidéo de présentation de l'atelier"></iframe>
        </div>
      </div>
    </section>

    <section class="fade-in">
      <h2>Nos précédents ateliers</h2>
      <div class="gallery">
        <div class="gallery-item">
          <img src="./images_videos/Participant.jpeg" alt="Participants en action" loading="lazy">
          <div class="gallery-caption">Participants en action</div>
        </div>
        <div class="gallery-item">
          <img src="./images_videos/Apprentisnge_collaboratif.jpeg" alt="Apprentissage collaboratif" loading="lazy">
          <div class="gallery-caption">Apprentissage collaboratif</div>
        </div>
        <div class="gallery-item">
          <img src="./images_videos/ministre.jpeg" alt="La ministre du numerique" loading="lazy">
          <div class="gallery-caption">La ministre du numerique</div>
        </div>

        <div class="gallery-item">
          <img src="./images_videos/Intervenats_en_action.jpeg" alt="Intervenants en action" loading="lazy">
          <div class="gallery-caption">Intervenants en action</div>
        </div>

        <div class="gallery-item">
          <img src="./images_videos/final.jpeg" alt="C'est la fin" loading="lazy">
          <div class="gallery-caption">C'est la fin</div>
        </div>
      </div>
    </section>

    <section class="fade-in">
      <h2>📅 Programme de l'atelier</h2>
      <div class="program">
        <div class="program-item">
          <div class="program-icon">📅</div>
          <div class="program-content">
            <strong>Date</strong>
            <span>Samedi 14 décembre 2026</span>
          </div>
        </div>
        <div class="program-item">
          <div class="program-icon">🕐</div>
          <div class="program-content">
            <strong>Horaire</strong>
            <span>14h00 – 17h00 (3h d'apprentissage intensif)</span>
          </div>
        </div>
        <div class="program-item">
          <div class="program-icon">👨‍💻</div>
          <div class="program-content">
            <strong>Intervenant</strong>
            <span>Prince KANGBODE, développeur web senior avec 3 ans d'expérience</span>
          </div>
        </div>
        <div class="program-item">
          <div class="program-icon">📍</div>
          <div class="program-content">
            <strong>Lieu</strong>
            <span>Golden Tulip</span>
          </div>
        </div>
        <div class="program-item">
          <div class="program-icon">🎯</div>
          <div class="program-content">
            <strong>Ce que tu vas apprendre</strong>
            <ul>
                <li>Métiers et carrières du numérique</li>
                <li>Technologies émergentes </li>
                <li>Transformation digitale</li>
                <li>Création et innovation</li>
                <li>Enjeux sociaux et éthiques</li>
                <li>Réseautage et orientation  Rencontrer des professionnels du secteur, des enseignants, des étudiants et des décideurs pour échanger des idées, poser des questions et créer des opportunités de collaboration ou d'emploi</li>
            </ul>
            
          </div>
        </div>
      </div>
    </section>

    <section id="inscription" class="fade-in">
      <h2>📝 Inscription gratuite</h2>
      <p class="intro-text">Places limitées à 200 participants • Premier arrivé, premier servi</p>
      
      <div class="form-container">
        <?php if ($message): ?>
          <div class="message <?= $messageType ?>"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST" action="#inscription" novalidate>
          <div class="form-group">
            <label for="nom">Nom complet *</label>
            <input 
              type="text" 
              id="nom" 
              name="nom" 
              required 
              placeholder="Ex: Clément Lionel"
              value="<?= isset($_POST['nom']) && $messageType === 'error' ? htmlspecialchars($_POST['nom']) : '' ?>">
          </div>
          
          <div class="form-group">
            <label for="email">Adresse email *</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              required 
              placeholder="ex: clement.lionel@email.com"
              value="<?= isset($_POST['email']) && $messageType === 'error' ? htmlspecialchars($_POST['email']) : '' ?>">
          </div>
          
          <div class="form-group">
            <label for="telephone">Téléphone *</label>
            <input 
              type="tel" 
              id="telephone" 
              name="telephone" 
              required 
              placeholder="Ex: +229 01 65 23 45 67"
              value="<?= isset($_POST['telephone']) && $messageType === 'error' ? htmlspecialchars($_POST['telephone']) : '' ?>">
          </div>
          
          <div class="form-group">
            <label for="niveau">Niveau en programmation *</label>
            <select id="niveau" name="niveau" required>
              <option value="">Sélectionnez votre niveau</option>
              <option value="debutant" <?= (isset($_POST['niveau']) && $_POST['niveau'] === 'debutant') ? 'selected' : '' ?>>🌱 Débutant complet</option>
              <option value="notions" <?= (isset($_POST['niveau']) && $_POST['niveau'] === 'notions') ? 'selected' : '' ?>>📚 Quelques notions</option>
              <option value="intermediaire" <?= (isset($_POST['niveau']) && $_POST['niveau'] === 'intermediaire') ? 'selected' : '' ?>>💪 Intermédiaire</option>
            </select>
          </div>
          
          <button type="submit" class="submit-btn">Confirmer mon inscription</button>
        </form>
      </div>
    </section>

    <footer>
      <p>&copy; 2026 Semaine du Numérique • Tous droits réservés</p>
    </footer>
  </div>

  <script>
    // Animation au scroll avec Intersection Observer
    const observerOptions = {
      threshold: 0.15,
      rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);
    
    document.querySelectorAll('.fade-in').forEach(el => {
      observer.observe(el);
    });
    
    // Scroll fluide pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
    
    // Auto-dismiss du message après 5 secondes
    const message = document.querySelector('.message');
    if (message && message.classList.contains('success')) {
      setTimeout(() => {
        message.style.opacity = '0';
        setTimeout(() => message.remove(), 300);
      }, 5000);
    }
  </script>
</body>
</html>