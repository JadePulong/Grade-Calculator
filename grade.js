document.getElementById("start").addEventListener('click', function(){
    document.getElementById("titleContainer").setAttribute('style','display: none;')
    document.getElementById("container").setAttribute('style','display: grid; animation: slideUp 1s forwards; animation-delay: .2s;')
    document.getElementById("header").setAttribute('style','animation: gradeOn 1s forwards; animation-delay: .1s;')
    document.getElementById("headerTitle").setAttribute('style','animation: gradeOnH1 1s forwards; animation-delay: .2s;')
})