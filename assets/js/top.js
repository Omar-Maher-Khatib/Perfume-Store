
let isAppearBtn = false;
window.onscroll = function () {
    const appearBtn = document.querySelector(".return-top");
    //console.log(window.scrollY);

    if(window.scrollY < 225){
        isAppearBtn = false;
        appearBtn.classList.remove("d-appear");
        appearBtn.classList.add("d-none-btn");
    }
    if(window.scrollY > 225){
        isAppearBtn = true;
        appearBtn.classList.remove("d-none");
        appearBtn.classList.add("d-appear");
    }
}

