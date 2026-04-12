<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    
      
   <div class="for-image" >   <h1>Amsterdam</h1></div>
     
      <h2 class="rev">Contact</h2>
<div class="container-glob">
    <div class="container">
  
 <button class="but" id="menu-toggle">☰Menu</button>
    <nav id="nav-mobile">
        <ul class="nav-mobile">
            <li><a href="./?p=Accueil">Accueil</a></li>
            <li><a href="./?p=geographie">Géographie</a></li>
            <li><a href="./?p=hisoire">Histoire</a></li>
            <li><a href="./?p=culture">Culture</a></li>
            <li><a href="./?p=Galerie">Galerie</a></li>
            <li><a href="./?p=contact">Contact</a></li>
            <li><a href="./?p=liens">Liens</a></li>
        </ul>
    </nav>
</div>
<a href="./?p=contact"><p class="fleche">&#8607</p></a>
    <p class="fleche">&#8607</p>

  
  <div class="container2">
    <h2 class="reve">Contact</h2>
     <div> <img class="image-geo" src="./image/contacts.jpg" alt="" width="300" ></div>
    
        
   <div class="container2" style="padding: 2rem; max-width: 600px; margin: 0 auto;">
            <form id="contactForm">
                <div class="form-group">
                    <label for="nom">Nom </label>
                    <input type="text" id="nom" name="nom" required placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label for="email">Prénom</label>
                    <input type="email" id="email" name="email" required placeholder="Votre prénom">
                </div>
                <div class="form-group">
                    <label for="sujet">Email</label>
                    <input type="text" id="sujet" name="sujet" required placeholder="vous@exemple.com">
                </div>
                <div class="form-group">
                    <label for="sujet">Ville</label>
                    <input type="text" id="sujet" name="sujet" required placeholder="Ville">
                </div>
                <div class="form-group">
                    <label for="message">Votre message</label><br>
                    <textarea id="message" name="message" rows="5" required placeholder=""></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Envoyer la requête</button>
            </form>
        </div>
</div>
    
<script src="js/index.js">
                
      
</script>
</body>
</html>