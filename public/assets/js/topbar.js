document.addEventListener('DOMContentLoaded', _ => {
  
    const items = [...document.getElementsByClassName('list__item')];
    const containerElem = document.getElementById('containerElem');
    const leftSideOfContainer = containerElem.getBoundingClientRect().left;
    const listElem = document.getElementById('list');
    let currentLeftValue = 0;
    
    window.setInterval(animationLoop, 15);
    
    function animationLoop() {
      const firstListItem = listElem.querySelector('.list__item:first-child');
      
      let rightSideOfFirstItem = firstListItem.getBoundingClientRect().right;
      
      if(rightSideOfFirstItem == leftSideOfContainer){
        currentLeftValue = -1;
        listElem.appendChild(firstListItem);
      }

      listElem.style.marginLeft = `${currentLeftValue}px`;
      currentLeftValue--;
    }
  });