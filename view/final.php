<link rel="stylesheet" href="assets/css/final.css?v=<?= rand() ?>">

<div class="container-conteudo" ontouchstart="window.location.href='home'">
    <!-- <img class="txt-chute" src="assets/img/txt-chute.png"> -->
    <img class="placar-final" src="assets/img/arena-placa.png">
    <img class="consolo-final" src="assets/img/game/consolo-img.png">
    <img class="bg-final" src="assets/img/bg-campo.jpg">
    

    <div class="logo"><img src="assets/img/final/logo.png"></div>
    <div class="parabens">Parabéns!</div>

    <div class="melhorChute">
        <div id="melhorId" class="score-melhor"></div>

    </div>
    <div class="pontuacao">
        <span id="scoreId" class="score"></span>
    </div>

</div>

<script type="text/javascript">
    setTimeout(animarInicio, 200);
    // setTimeout(trocarTela, 5000)

    function trocarTela() {
        window.location.href = "home"
    }

    
    const urlParams = new URLSearchParams(window.location.search)

    const pontuacao = urlParams.get("pontos")

    const melhor = urlParams.get("melhor")
    console.log(melhor)

    function animarInicio() {

        if (pontuacao > 0) {

            setTimeout(function() {
                $(".pontuacao").show("fade", {
                    direction: "up"
                }, 1000);
                $(".parabens").show("fade",700);
            }, 1500);

            setTimeout(function() {
                $(".melhorChute").show("fade", {
                    direction: "up"
                }, 1000);
            }, 1500);
            setTimeout(function() {
                $(".logo").show("fade", 600);
            }, 1500);
        } else {

            $(".consolo-final").show("slide", {
                direction: "up"
            }, 2000);
        }
    }

    setTimeout(function(){
            let control = 0;
            setInterval(() => {
                if(control == pontuacao){
                    clearInterval();
                }else{
                    control = control +5;
                    $("#scoreId").html("Seu Score foi de <b>"+control+"</b> pontos");

                }
            },50);
        },1);


    setTimeout(function(){
            let control = 0;
            setInterval(() => {
                if(control == melhor){
                    clearInterval();
                }else{
                    control= control+10;
                    $("#melhorId").html("Seu melhor chute foi de <b>"+control+"</b>");

                }
            },50);
        },1);
</script>