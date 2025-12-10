const phrases = ["Bienvenue sur mon portfolio  ", "Je suis développeuse  ", "Je suis technicien  du son   "];
let i = 0;
let j = 0;
let currentPhrase = [];
let isDeleting = false;
let isEnd = false;
const element = document.getElementById('typewriter');

function loop() {
  element.innerHTML = currentPhrase.join('');

  if (i < phrases.length) {
    if (!isDeleting && j <= phrases[i].length) {
      currentPhrase.push(phrases[i][j]);
      j++;
    }

    if (isDeleting && j > 0) {
      currentPhrase.pop();
      j--;
    }

    if (j === phrases[i].length) {
      isEnd = true;
      isDeleting = true;
    }

    if (isDeleting && j === 0) {
      currentPhrase = [];
      isDeleting = false;
      i++;
      if (i >= phrases.length) {
        i = 0;
      }
    }
  }

  const speed = isEnd ? 600 : isDeleting ? 50 : 100;
  isEnd = false;
  setTimeout(loop, speed);
}
loop()

var themeBtn = document.getElementById("theme");
var navLinks = document.querySelectorAll(".nav-link");
var cards = document.querySelectorAll(".card");
var info = document.getElementById("info");
var form = document.querySelector("form");
var inputs = document.querySelectorAll("input, textarea");
var rs = document.getElementById("rs");
var btnNav = document.getElementById("btnNav");

themeBtn.onclick = function () {
    document.body.classList.toggle("light-theme");

    if (document.body.classList.contains("light-theme")) {
        // Body
        document.body.classList.remove("bg-dark", "text-light");
        document.body.classList.add("bg-light", "text-dark");

        // Nav links
        navLinks.forEach(link => {
            link.classList.remove("text-light");
            link.classList.add("text-dark");
        });

        // Cards
        cards.forEach(c => {
            c.classList.remove("bg-dark", "text-light");
            c.classList.add("bg-light", "text-dark");
            c.style.boxShadow = "none"; // supprime box-shadow en mode clair
        });

        // Bouton thème
        themeBtn.innerHTML = '<i class="fa-regular fa-moon"></i>';
        themeBtn.classList.remove("btn-outline-light");
        themeBtn.classList.add("btn-outline-dark");

        // Inputs et textarea
        inputs.forEach(input => {
            input.style.backgroundColor = "white";
            input.style.color = "black";
            input.style.border = "1px solid #000";
            input.style.boxShadow = "none"; // supprime l'ombre
        });

        // Info et réseaux sociaux
        info.style.backgroundColor = "white";
        info.style.color = "black";
        rs.style.backgroundColor = "white";
        rs.style.color = "black";

        // Hamburger navbar
        btnNav.style.backgroundImage = "url('data:image/svg+xml;charset=utf8,<svg viewBox=\"0 0 30 30\" xmlns=\"http://www.w3.org/2000/svg\"><path stroke=\"black\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-miterlimit=\"10\" d=\"M4 7h22M4 15h22M4 23h22\"/></svg>')";

    } else {
        // Body
        document.body.classList.remove("bg-light", "text-dark");
        document.body.classList.add("bg-dark", "text-light");

        // Nav links
        navLinks.forEach(link => {
            link.classList.remove("text-dark");
            link.classList.add("text-light");
        });

        // Cards
        cards.forEach(c => {
            c.classList.remove("bg-light", "text-dark");
            c.classList.add("bg-dark", "text-light");
            c.style.boxShadow = "4px 8px 20px rgba(199, 199, 199, 0.662)";
        });

        // Bouton thème
        themeBtn.innerHTML = '<i class="fa-regular fa-sun"></i>';
        themeBtn.classList.remove("btn-outline-dark");
        themeBtn.classList.add("btn-outline-light");

        // Inputs et textarea
        inputs.forEach(input => {
            input.style.backgroundColor = "#5b5b5b";
            input.style.color = "white";
            input.style.border = "1px solid rgb(36, 212, 243)";
            input.style.boxShadow = "1px 1px 30px rgb(36, 212, 243)";
        });

        // Info et réseaux sociaux
        info.style.backgroundColor = "#5b5b5b";
        info.style.color = "white";
        rs.style.backgroundColor = "#5b5b5b";
        rs.style.color = "white";

        // Hamburger navbar
        btnNav.style.backgroundImage = "url('data:image/svg+xml;charset=utf8,<svg viewBox=\"0 0 30 30\" xmlns=\"http://www.w3.org/2000/svg\"><path stroke=\"white\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-miterlimit=\"10\" d=\"M4 7h22M4 15h22M4 23h22\"/></svg>')";
    }
};
