<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>

    <div class="container">
         <h1>user</h1>
        <div class="gallery__wrapper">
            <div class="gallery__imgs">
                <div class="img1"></div>
                <div class="img2"></div>
                <div class="img3"></div>
            </div>
            <div class="gallery__btns">
                <button class="left" id="left"><</button>
                <button class="right" id="right">></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', ()=>{
            const galleryImgs = document.querySelector('.gallery__imgs') 
            const left = document.getElementById('left') 
            const right = document.getElementById('right')
                
            const totalSlides = document.querySelectorAll('.gallery__imgs > div').length
            let currentSlide = 0

            left.addEventListener('click', ()=>{
                if(currentSlide < totalSlides-1){
                    currentSlide++
                    alert('l')
                    updateSlide()
                }
            })

            right.addEventListener('click', ()=>{
                if(currentSlide > 0){
                    currentSlide--
                    alert('r')
                    updateSlide()
                }
            })
            function updateSlide(){
                const translateValue = -currentSlide*100 + '%'
                 galleryImgs.style.transform = 'translateX(' + translateValue + ')';
                // galleryImgs.style.transform = `translateX('{translateValue}')`
            }
        })
  
</script>
</body>
</html>