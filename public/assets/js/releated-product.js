function img(anything) {
    document.querySelector("#slide").src = anything;
    changeBorder()
  }
  function img2(anything) {
    document.querySelector("#slide2").src = anything;
    changeBorder()
  }
  function img3(anything) {
    document.querySelector("#slide3").src = anything;
    changeBorder()
  }
  function img4(anything) {
    document.querySelector("#slide4").src = anything;
    changeBorder()
  }
  
  
  
  function change(change) {
    const line = document.querySelector(".home");
    line.style.background = change;
  }
  
  // function changeBorder() {
  //     document.getElementById('#slide-img').classList.add('.active')
  // }
  
  // console.log(changeBorder());
  