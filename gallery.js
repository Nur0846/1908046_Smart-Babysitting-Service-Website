document.addEventListener('DOMContentLoaded', () => {
    const boxes = document.querySelectorAll('.box');
    
    boxes.forEach((box, index) => {
      const image = box.querySelector('img');
      const imageUrl = image.src;
  
      box.addEventListener('click', () => {
        const modal = document.createElement('div');
        modal.classList.add('modal');
  
        const modalImage = document.createElement('img');
        modalImage.src = imageUrl;
        modalImage.alt = image.alt;
  
        const closeButton = document.createElement('button');
        closeButton.innerHTML = '&#10005;';
        closeButton.classList.add('close-btn');
        
        const prevButton = document.createElement('button');
        prevButton.innerHTML = '&#8249;';
        prevButton.classList.add('prev-btn');
        
        const nextButton = document.createElement('button');
        nextButton.innerHTML = '&#8250;';
        nextButton.classList.add('next-btn');
        
        modal.appendChild(closeButton);
        modal.appendChild(prevButton);
        modal.appendChild(modalImage);
        modal.appendChild(nextButton);
        
        document.body.appendChild(modal);
        
        closeButton.addEventListener('click', () => {
          modal.remove();
        });
        
        prevButton.addEventListener('click', () => {
          const prevIndex = (index - 1 + boxes.length) % boxes.length;
          const prevImage = boxes[prevIndex].querySelector('img');
  
          modalImage.src = prevImage.src;
          modalImage.alt = prevImage.alt;
        });
        
        nextButton.addEventListener('click', () => {
          const nextIndex = (index + 1) % boxes.length;
          const nextImage = boxes[nextIndex].querySelector('img');
  
          modalImage.src = nextImage.src;
          modalImage.alt = nextImage.alt;
        });
      });
    });
  });
  