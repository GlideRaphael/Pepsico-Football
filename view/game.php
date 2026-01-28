<link rel="stylesheet" href="assets/css/game.css?v=<?= rand() ?>">

<div id="container" class="container-conteudo">
    
    <img class="placar" src="assets/img/game/placar-game.png">
    <img class="bola-1" src="assets/img/game/bola.png">
    <img class="bola-2" src="assets/img/game/bola.png">
    <img class="bola-3" src="assets/img/game/bola.png">

    <div class="score">
        <div id="valor-score">0000</div>
    </div>
    <div class="sumirMarca">
        <img id="teste" src="assets/img/game/bola.png">
    </div>
    

    <audio id="bolaTrave" hidden  controls="controls">
    <source src="assets/som/bola-trave.mp3" type="audio/mp3" />
    </audio>

    <audio id="apitoJuiz"  hidden  controls="controls">
    <source src="assets/som/apito.mp3" type="audio/mp3" />
    </audio>

    <audio id="torcida"  hidden  controls="controls">
    <source src="assets/som/torcida-gol.mp3" type="audio/mp3" />
    </audio>


    
    <!-- MAPEAMENTO EM REALÇÃO A POSIÇÃO DO GOLEIRO -->

    <!-- <div id="score30" class="pontuacao" ontouchstart="pontuacao(30);count()"></div>
    <div id="score50" class="pontuacao" ontouchstart="pontuacao(50);count()"></div>
    <div id="score70d" class="pontuacao" ontouchstart="pontuacao(70);count()"></div>
    <div id="score70e" class="pontuacao" ontouchstart="pontuacao(70);count()"></div>
    <div id="score100d" class="pontuacao" ontouchstart="pontuacao(100);count()"></div>
    <div id="score100e" class="pontuacao" ontouchstart="pontuacao(100);count()"></div> 
    <div class="travessao" ontouchstart="errouTrave();count()"></div>
    <div class="trave-esquerda" ontouchstart="errouTrave();count()"></div>
    <div class="trave-direita" ontouchstart="errouTrave();count()"></div>

    <div class="fora" ontouchstart="errouFora();count()"></div>-->

    <!-- BAIXO DIREITA -->

    <div id="trave-direita-bd" ontouchstart="errouTrave();count()"></div>
    <div id="fora-bd" ontouchstart="errouFora();count()"></div>
    <div id="score30-bd" ontouchstart="pontuacao(100);count()"></div>
    <div id="score30-bd2" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-bd" ontouchstart="pontuacao(500);count()"></div>
    

    <div id="score30-bd3" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-bd3" ontouchstart="pontuacao(500);count()"></div>
    


    <!-- BAIXO ESQUERDA -->

    <div id="trave-esquerda-be" ontouchstart="errouTrave();count()"></div>
    <div id="fora-be" ontouchstart="errouFora();count()"></div>
    <div id="score30-be" ontouchstart="pontuacao(100);count()"></div>
    <div id="score30-be2" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-be" ontouchstart="pontuacao(500);count()"></div>

    <div id="score30-be3" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-be3" ontouchstart="pontuacao(500);count()"></div>
    <!-- ESQUERDA -->
    
    <div id="score30-e" ontouchstart="pontuacao(100);count()"></div>
    <div id="score30-e2" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-e" ontouchstart="pontuacao(500);count()"></div>
    <!-- <div id="score100-e" ontouchstart="pontuacao(1000);count()"></div> -->
    <div id="score50-e" ontouchstart="pontuacao(1000);count()"></div>
    <div id="defende" ontouchstart="defendeu();count()"></div>

    <div id="score30-e3" ontouchstart="pontuacao(1000);count()"></div>
    <div id="score70-e2" ontouchstart="pontuacao(500);count()"></div>


    <!-- DIREITO -->
    
    <div id="score30-d" ontouchstart="pontuacao(100);count()"></div>
    <div id="score30-d2" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-d" ontouchstart="pontuacao(500);count()"></div>
    <!-- <div id="score100-d" ontouchstart="pontuacao(1000);count()"></div> -->
    <div id="score50-d" ontouchstart="pontuacao(1000);count()"></div>
    <div id="defende-d" ontouchstart="defendeu();count()"></div>

    <div id="score30-d3" ontouchstart="pontuacao(100);count()"></div>
    <div id="score70-d2" ontouchstart="pontuacao(500);count()"></div>


    <!-- CENTRO CIMA -->

    <div id="score50-cc" ontouchstart="pontuacao(1000);count()"></div>


    <!-- CENTRO -->

    <div id="score50-c" ontouchstart="pontuacao(1000);count()"></div>
    <div id="score30-c" ontouchstart="pontuacao(100);count()"></div>
    <!-- FIM MAPEAMENTO -->






    <!-- GOLEIRO -->
    <div class="mudarAnimacao">
    <img id="animacao-1" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/18.png" ontouchstart="defendeu();count()">
    <img id="animacao-19" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/19.png" ontouchstart="defendeu();count()">
    <img id="animacao-20" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/20.png" ontouchstart="defendeu();count()">
    <img id="animacao-21" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/21.png" ontouchstart="defendeu();count()">
    <img id="animacao-22" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/22.png" ontouchstart="defendeu();count()">
    <img id="animacao-23" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/23.png" ontouchstart="defendeu();count()">
    <img id="animacao-24" class="goleiro-esperando" src="assets/img/goleiro/goleiro-esperando/24.png" ontouchstart="defendeu();count()">
    </div>
    
    <!-- CENTRO -->
    <div class="goleiroSumir">
    <img id="animacao-1c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18c" class="goleiro-centro" src="assets/img/goleiro/goleiro-centro/18.png" ontouchstart="defendeu();count()">
    </div>
    <!-- CENTRO CIMA -->
    <div class="goleiroSumir">
    <img id="animacao-1cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/18.png" ontouchstart="defendeu();count()">
    <img id="animacao-19cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/19.png" ontouchstart="defendeu();count()">
    <img id="animacao-20cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/20.png" ontouchstart="defendeu();count()">
    <img id="animacao-21cc" class="goleiro-centro-cima" src="assets/img/goleiro/goleiro-centro-cima/21.png" ontouchstart="defendeu();count()">
    </div>
    <!-- BAIXO ESQUERDA -->
    <div class="goleiroSumir">
    <img id="animacao-1be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18be" class="goleiro-baixo-esquerda" src="assets/img/goleiro/goleiro-baixo-esquerda/18.png" ontouchstart="defendeu();count()">
    </div>
    <!-- BAIXO DIREITO -->
    <div class="goleiroSumir">
    <img id="animacao-1bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18bd" class="goleiro-baixo-direita" src="assets/img/goleiro/goleiro-baixo-direita/18.png" ontouchstart="defendeu();count()">
    </div>
    <!-- DIREITO -->
    <div class="goleiroSumir">
    <img id="animacao-1d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/18.png" ontouchstart="defendeu();count()">
    <img id="animacao-19d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/19.png" ontouchstart="defendeu();count()">
    <img id="animacao-20d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/20.png" ontouchstart="defendeu();count()">
    <img id="animacao-21d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/21.png" ontouchstart="defendeu();count()">
    <img id="animacao-22d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/22.png" ontouchstart="defendeu();count()">
    <img id="animacao-23d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/23.png" ontouchstart="defendeu();count()">
    <img id="animacao-24d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/24.png" ontouchstart="defendeu();count()">
    <img id="animacao-25d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/25.png" ontouchstart="defendeu();count()">
    <img id="animacao-26d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/26.png" ontouchstart="defendeu();count()">
    <img id="animacao-27d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/27.png" ontouchstart="defendeu();count()">
    <img id="animacao-28d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/28.png" ontouchstart="defendeu();count()">
    <img id="animacao-29d" class="goleiro-direita" src="assets/img/goleiro/goleiro-direita/29.png" ontouchstart="defendeu();count()">
    </div>
    <!-- ESQUERDO -->
    <div class="goleiroSumir">
    <img id="animacao-1e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/1.png" ontouchstart="defendeu();count()">
    <img id="animacao-2e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/2.png" ontouchstart="defendeu();count()">
    <img id="animacao-3e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/3.png" ontouchstart="defendeu();count()">
    <img id="animacao-4e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/4.png" ontouchstart="defendeu();count()">
    <img id="animacao-5e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/5.png" ontouchstart="defendeu();count()">
    <img id="animacao-6e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/6.png" ontouchstart="defendeu();count()">
    <img id="animacao-7e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/7.png" ontouchstart="defendeu();count()">
    <img id="animacao-8e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/8.png" ontouchstart="defendeu();count()">
    <img id="animacao-9e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/9.png" ontouchstart="defendeu();count()">
    <img id="animacao-10e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/10.png" ontouchstart="defendeu();count()">
    <img id="animacao-11e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/11.png" ontouchstart="defendeu();count()">
    <img id="animacao-12e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/12.png" ontouchstart="defendeu();count()">
    <img id="animacao-13e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/13.png" ontouchstart="defendeu();count()">
    <img id="animacao-14e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/14.png" ontouchstart="defendeu();count()">
    <img id="animacao-15e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/15.png" ontouchstart="defendeu();count()">
    <img id="animacao-16e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/16.png" ontouchstart="defendeu();count()">
    <img id="animacao-17e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/17.png" ontouchstart="defendeu();count()">
    <img id="animacao-18e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/18.png" ontouchstart="defendeu();count()">
    <img id="animacao-19e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/19.png" ontouchstart="defendeu();count()">
    <img id="animacao-20e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/20.png" ontouchstart="defendeu();count()">
    <img id="animacao-21e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/21.png" ontouchstart="defendeu();count()">
    <img id="animacao-22e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/22.png" ontouchstart="defendeu();count()">
    <img id="animacao-23e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/23.png" ontouchstart="defendeu();count()">
    <img id="animacao-24e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/24.png" ontouchstart="defendeu();count()">
    <img id="animacao-25e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/25.png" ontouchstart="defendeu();count()">
    <img id="animacao-26e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/26.png" ontouchstart="defendeu();count()">
    <img id="animacao-27e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/27.png" ontouchstart="defendeu();count()">
    <img id="animacao-28e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/28.png" ontouchstart="defendeu();count()">
    <img id="animacao-29e" class="goleiro-esquerda" src="assets/img/goleiro/goleiro-esquerda/29.png" ontouchstart="defendeu();count()"> 
    </div>
    <!-- FIM ANIMAÇÔES -->







    <!-- <button onclick="window.location.href=""></button> -->

    <div class="defendeu">
        <Div id="txt-erro">DEFENDEU!</Div>
    </div>

    <div id="score30" class="pontuacao" ontouchstart="pontuacao(1000);count()"></div>
    <div id="score50" class="pontuacao" ontouchstart="pontuacao(1000);count()"></div>
    <div id="score70d" class="pontuacao" ontouchstart="pontuacao(500);count()"></div>
    <div id="score70e" class="pontuacao" ontouchstart="pontuacao(500);count()"></div>
    <!-- <div id="score100d" class="pontuacao" ontouchstart="pontuacao(1000);count()"></div> -->
    <!-- <div id="score100e" class="pontuacao" ontouchstart="pontuacao(1000);count()"></div> -->
    <div class="block"></div>

    <div class="erro">
        <div id="txt-erro">ERROU!</Div>
    </div>
    <div class="travessao" ontouchstart="errouTrave();count()"></div>
    <div class="trave-esquerda" ontouchstart="errouTrave();count()"></div>
    <div class="trave-direita" ontouchstart="errouTrave();count()"></div>

    <div class="fora" ontouchstart="errouFora();count()"></div>


    <div id="txtgol">Goooooool</div>
    <img class="gol" src="assets/img/game/gol.png">
    <img class="bg-gol" src="assets/img/game/bg-game.png">

    <div class="contagem">
        <div id="cont">PREPARE-SE</Div>

    </div>

    <div id="valor1">0</div>
    <div id="valor2">0</div>
    <div id="valor3">0</div>
    
</div>

<script type="text/javascript">
    // setTimeout(contagemPrimeiroChute, 0);
    // setInterval(goleiroEsperando, 1199);
    var i=0;

    var chutePlayer = setTimeout(function(){
        console.log("I: "+(i++))
        errouFora();
        // count();
    }, 6500);
        
    // AUDIO
     bolaTrave = document.getElementById('bolaTrave');
        
    function playTrave(){
        
        bolaTrave.play();
        apitoJuiz.volume = 0.5;
    }

    apitoJuiz = document.getElementById('apitoJuiz');
 
    function playApito(){
        apitoJuiz.play();
        apitoJuiz.volume = 0.5;
    }

    torcida = document.getElementById('torcida');
 
    function playTorcida(){
        torcida.play();
        torcida.volume = 0.5;
    }


    document.addEventListener('click', printMousePos, true);
    function printMousePos(e){

      cursorX = e.pageX;
      cursorY= e.pageY;
      

      mostrarToque(cursorX, cursorY)
    }

    function mostrarToque(x, y){
        var d = document.getElementById('teste');
        var xSub =  x - 44
        var ySub =  y - 44
        d.style.position = "absolute";
        d.style.left = xSub+'px';
        d.style.top = ySub+'px';
        $("#teste").show("fade", 10)
        setTimeout(function() {$("#teste").hide("fade", 10)},4000)
    }
    

    function decisaoGoleiro() {
       var decisao = Math.floor(Math.random() * 6 + 1)
    //    var decisao = 2
        
       
    //    console.log(decisao)

       if(decisao == 1){
            setTimeout(function(){goleiroCentro();},5000)
       }
       if(decisao == 2){
            setTimeout(function(){goleiroCentroCima();},5000)
       }
       if(decisao == 3){
            setTimeout(function(){goleiroDireita();},5000)
       }
       if(decisao == 4){
            setTimeout(function(){goleiroEsquerda();},5000)
       }
       if(decisao == 5){
            setTimeout(function(){goleiroBaixoDireita();},5000)
       }
       if(decisao == 6){
            setTimeout(function(){goleiroBaixoEsquerda();},5000)
       }


       setTimeout(function(){$(".mudarAnimacao").hide("fade",0)},5000)
       setTimeout(function(){$(".goleiroSumir").show("fade",0)},4500)
       setTimeout(function(){ sumirGoleiroPulo()},2000)
       
    }



    var melhorPontuacao = 0;

    var bola = 1;



    function pontuacao(acerto) {
        // gol()
        
        var valorDaDiv = $("#valor-score").text()
        var converter = parseInt(valorDaDiv);
        var score = acerto + converter
        document.getElementById("valor-score").innerHTML = score;
        $(".block").show("fade", 100);
        setTimeout(function() {
            $(".gol").show("fade", 100)
            $("#txtgol").show("fade", 100)

            animacaoGol()
            


        }, 0);

        setTimeout(function() {
            playTorcida()
        }, 0);
        
        setTimeout(function() {
            $(".gol").hide("fade", 100)
            $("#txtgol").hide("fade", 100)
        }, 2500);
        setTimeout(contagemPrimeiroChute, 3000);
        
        setTimeout(function(){$(".mudarAnimacao").show("fade",10)},3000)
        setTimeout(function(){$(".goleiroSumir").hide("fade",0)},2000)
        setTimeout(function(){ sumirGoleiroPulo()},2000)
        setTimeout(function(){ limparMapeamento()},0)
    }

    function defendeu() {
        var valorDaDiv = $("#valor-score").text()
        var converter = parseInt(valorDaDiv);
        var score = 100 + converter
        document.getElementById("valor-score").innerHTML = score;
        $(".block").show("fade", 100);
        setTimeout(function() {
            $(".defendeu").show("fade", 100)
        }, 0);
        setTimeout(function() {
            $(".defendeu").hide("fade", 100)
        }, 2000);
        setTimeout(contagemPrimeiroChute, 4000)
        
        setTimeout(function(){$(".mudarAnimacao").show("fade",10)},3000)
        setTimeout(function(){$(".goleiroSumir").hide("fade",0)},2000)
        setTimeout(function(){ sumirGoleiroPulo()},2000)
        setTimeout(function(){ limparMapeamento()},0)
    }

    function count() {
        clearTimeout(chutePlayer);
        contagemBola(bola);
        // console.log(bola)
        bola++
        // console.log("COUNT")
        chutePlayer = setTimeout(function(){
            console.log("I2: "+(i++))
            errouFora();
            count();
        }, 10000);
        
    }





    function errouTrave() {
        var valorDaDiv = $("#valor-score").text()
        var converter = parseInt(valorDaDiv);
        var score = 100 + converter
        document.getElementById("valor-score").innerHTML = score;
        setTimeout(function(){ playTrave()},0)
        $(".block").show("fade", 100);
        setTimeout(function() {
            $(".erro").show("fade", 100)
        }, 0);
        setTimeout(function() {
            $(".erro").hide("fade", 100)
        }, 2000);
        setTimeout(contagemPrimeiroChute, 4000)
        
        
        setTimeout(function(){$(".mudarAnimacao").show("fade",10)},3000)
        setTimeout(function(){$(".goleiroSumir").hide("fade",0)},2000)
        setTimeout(function(){ sumirGoleiroPulo()},2000)
        setTimeout(function(){ limparMapeamento()},0)
    }

    function errouFora() {
        var valorDaDiv = $("#valor-score").text()
        var converter = parseInt(valorDaDiv);
        var score = 100 + converter
        document.getElementById("valor-score").innerHTML = score;
        // console.log("ERROU")
        $(".block").show("fade", 100);
        setTimeout(function() {
            $(".erro").hide("fade", 100)
            $(".erro").show("fade", 100)
        }, 0);
        setTimeout(function() {
            $(".erro").hide("fade", 100)
        }, 2000);
        setTimeout(contagemPrimeiroChute, 3000)
        
        
        setTimeout(function(){$(".mudarAnimacao").show("fade",10)},3000)
        setTimeout(function(){$(".goleiroSumir").hide("fade",0)},2000)
        setTimeout(function(){ sumirGoleiroPulo()},2000)
        setTimeout(function(){ limparMapeamento()},0)
        
       

    }

    


    // DINAMICA DO GAME
    function contagemPrimeiroChute() {
        $(".sumirMarca").hide("fade",100)
        $(".block").show("fade", 100);
        setTimeout(function() {
            $(".contagem").show("fade", 100)
        }, 0);
        setTimeout(function() {
            document.getElementById("cont").innerHTML = "3";
        }, 1000);
        setTimeout(function() {
            document.getElementById("cont").innerHTML = "2";
        }, 2000);
        setTimeout(function() {
            document.getElementById("cont").innerHTML = "1";
        }, 3000);
        // setInterval(function () {$(".contagem").hide("fade", 100)}, 3200);
        setTimeout(function() {
            document.getElementById("cont").innerHTML = "CHUTE";
        }, 4000);
        setTimeout(function() {
            document.getElementById("cont").innerHTML = "PREPARE-SE";
        }, 4700);
        setTimeout(function() {
            $(".contagem").hide("fade", 100)
        }, 4500);
        setTimeout(function() {
            $(".block").hide("fade", 100)
        }, 4000);
        setTimeout(function() {
            $(".sumirMarca").show("fade",0)
        }, 4000);
        

        setTimeout(function(){ playApito()}, 3700)
        decisaoGoleiro()
    }

  

    function contagemBola(bola) {
        if (bola == 1) {
            setTimeout(function() {
                $(".bola-1").show("fade", 100)
            }, 0);

            setTimeout(function(){ 
            var valorDaDiv = $("#valor-score").text()
            document.getElementById("valor1").innerHTML = valorDaDiv; 
    }, 0);
            
        }
        if (bola == 2) {
            setTimeout(function() {
                $(".bola-2").show("fade", 100)
            }, 0);


            setTimeout(function(){ 
            var valorDaDiv = $("#valor-score").text()
            var converte1 = parseInt(valorDaDiv)
            var valor2 = $("#valor1").text()
            var converte2 = parseInt(valor2)
            var subvalor = converte1 - converte2
            document.getElementById("valor2").innerHTML = subvalor;
            }, 0);
            
        }
        if (bola == 3) {
            setTimeout(function() {
                $(".bola-3").show("fade", 100)
                setTimeout(function(){ 
                    var valorDaDiv = $("#valor-score").text()
                    var converte1 = parseInt(valorDaDiv)
                    // console.log(converte1)
                    var valor2 = $("#valor1").text()
                    var converte2 = parseInt(valor2)
                    var valor3 = $("#valor2").text()
                    var converte3 = parseInt(valor3)
                    
                    var subvalor =  converte1 - converte2 - converte3;

                    document.getElementById("valor3").innerHTML = subvalor; 
                }, 0);

            }, 0);
            setTimeout(function() {
                var valor1 = $("#valor1").text()
                var converte1 = parseInt(valor1)
                var valor2 = $("#valor2").text()
                var converte2 = parseInt(valor2)
                var valor3 = $("#valor3").text()
                var converte3 = parseInt(valor3)

                var maiorValor = Math.max(converte1, converte2, converte3);

                console.log(maiorValor)

                
                var valorDaDiv = $("#valor-score").text()
                var converter = parseInt(valorDaDiv);
                // window.location.href = "final?pontos=" + converter + "&melhor=" + maiorValor;
                window.location.href = "home";

            }, 3000);

        }
    }


    // GOLEIRO

    function goleiroEsperando() {
            setTimeout(function(){$("#animacao-1").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18").show("fade",10)},950)
            setTimeout(function(){$("#animacao-18").hide("fade",10)},1000)
            setTimeout(function(){$("#animacao-19").show("fade",10)},1000)
            setTimeout(function(){$("#animacao-19").hide("fade",10)},1050)
            setTimeout(function(){$("#animacao-20").show("fade",10)},1050)
            setTimeout(function(){$("#animacao-20").hide("fade",10)},1100)
            setTimeout(function(){$("#animacao-21").show("fade",10)},1100)
            setTimeout(function(){$("#animacao-21").hide("fade",10)},1150)
            setTimeout(function(){$("#animacao-22").show("fade",10)},1150)
            setTimeout(function(){$("#animacao-22").hide("fade",10)},1200)
            setTimeout(function(){$("#animacao-23").show("fade",10)},1200)
            setTimeout(function(){$("#animacao-23").hide("fade",10)},1250)
            setTimeout(function(){$("#animacao-24").show("fade",10)},1250)
            setTimeout(function(){$("#animacao-24").hide("fade",10)},1300)
    }

    function goleiroCentro() {
            setTimeout(function(){$("#score50-c").show("fade",10)},200)
            setTimeout(function(){$("#score30-c").show("fade",10)},600)

            setTimeout(function(){$("#animacao-1c").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1c").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2c").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2c").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3c").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3c").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4c").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4c").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5c").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5c").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6c").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6c").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7c").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7c").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8c").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8c").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9c").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9c").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10c").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10c").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11c").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11c").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12c").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12c").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13c").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13c").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14c").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14c").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15c").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15c").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16c").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16c").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17c").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17c").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18c").show("fade",10)},950)
            
    }

    function goleiroCentroCima() {
            setTimeout(function(){$("#score50-cc").show("fade",10)},0)
            setTimeout(function(){$("#score50-cc").hide("fade",10)},500)
            setTimeout(function(){$("#score50-cc").show("fade",10)},1000)

            setTimeout(function(){$("#animacao-1cc").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1cc").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2cc").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2cc").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3cc").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3cc").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4cc").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4cc").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5cc").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5cc").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6cc").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6cc").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7cc").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7cc").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8cc").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8cc").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9cc").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9cc").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10cc").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10cc").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11cc").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11cc").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12cc").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12cc").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13cc").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13cc").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14cc").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14cc").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15cc").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15cc").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16cc").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16cc").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17cc").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17cc").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18cc").show("fade",10)},950)
            setTimeout(function(){$("#animacao-18cc").hide("fade",10)},1000)
            setTimeout(function(){$("#animacao-19cc").show("fade",10)},1000)
            setTimeout(function(){$("#animacao-19cc").hide("fade",10)},1050)
            setTimeout(function(){$("#animacao-20cc").show("fade",10)},1050)
            setTimeout(function(){$("#animacao-20cc").hide("fade",10)},1100)
            setTimeout(function(){$("#animacao-21cc").show("fade",10)},1100)
            
    }
            
    

    function goleiroBaixoEsquerda() {
            setTimeout(function(){$("#trave-esquerda-be").show("fade",10)},0)
            setTimeout(function(){$("#fora-be").show("fade",10)},0)
            setTimeout(function(){$("#score70-be").show("fade",10)},600)
            setTimeout(function(){$("#score30-be").show("fade",10)},650)
            setTimeout(function(){$("#score30-be2").show("fade",10)},600)

            setTimeout(function(){$("#score30-be3").show("fade",10)},0)
            setTimeout(function(){$("#score30-be3").hide("fade",10)},400)
            setTimeout(function(){$("#score70-be3").show("fade",10)},0)
            setTimeout(function(){$("#score70-be3").hide("fade",10)},600)

            setTimeout(function(){$("#animacao-1be").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1be").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2be").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2be").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3be").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3be").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4be").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4be").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5be").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5be").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6be").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6be").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7be").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7be").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8be").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8be").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9be").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9be").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10be").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10be").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11be").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11be").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12be").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12be").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13be").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13be").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14be").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14be").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15be").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15be").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16be").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16be").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17be").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17be").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18be").show("fade",10)},950)
            
    }

    function goleiroBaixoDireita() {
            setTimeout(function(){$("#trave-direita-bd").show("fade",10)},0)
            setTimeout(function(){$("#fora-bd").show("fade",10)},0)
            setTimeout(function(){$("#score70-bd").show("fade",10)},600)
            setTimeout(function(){$("#score30-bd").show("fade",10)},650)
            setTimeout(function(){$("#score30-bd2").show("fade",10)},600)
            
            setTimeout(function(){$("#score30-bd3").show("fade",10)},0)
            setTimeout(function(){$("#score30-bd3").hide("fade",10)},400)
            setTimeout(function(){$("#score70-bd3").show("fade",10)},0)
            setTimeout(function(){$("#score70-bd3").hide("fade",10)},600)

            setTimeout(function(){$("#animacao-1bd").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1bd").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2bd").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2bd").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3bd").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3bd").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4bd").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4bd").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5bd").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5bd").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6bd").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6bd").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7bd").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7bd").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8bd").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8bd").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9bd").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9bd").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10bd").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10bd").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11bd").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11bd").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12bd").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12bd").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13bd").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13bd").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14bd").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14bd").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15bd").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15bd").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16bd").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16bd").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17bd").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17bd").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18bd").show("fade",10)},950)
            
    }


    function goleiroDireita() {
            setTimeout(function(){$("#score50-d").show("fade",10)},0)
            setTimeout(function(){$("#score100-d").show("fade",10)},0)
            setTimeout(function(){$("#score70-d").show("fade",10)},1100)
            setTimeout(function(){$("#score30-d").show("fade",10)},750)
            setTimeout(function(){$("#score30-d2").show("fade",10)},1100)
            setTimeout(function(){$("#defende-d").show("fade",10)},100)
            setTimeout(function(){$("#defende-d").hide("fade",10)},1000)
            setTimeout(function(){$("#score30-d3").show("fade",10)},0)
            setTimeout(function(){$("#score70-d2").show("fade",10)},0)
            setTimeout(function(){$("#score30-d3").hide("fade",10)},650)
            setTimeout(function(){$("#score70-d2").hide("fade",10)},850)
            
            setTimeout(function(){$("#animacao-1d").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1d").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2d").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2d").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3d").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3d").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4d").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4d").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5d").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5d").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6d").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6d").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7d").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7d").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8d").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8d").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9d").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9d").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10d").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10d").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11d").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11d").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12d").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12d").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13d").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13d").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14d").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14d").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15d").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15d").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16d").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16d").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17d").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17d").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18d").show("fade",10)},950)
            setTimeout(function(){$("#animacao-18d").hide("fade",10)},1000)
            setTimeout(function(){$("#animacao-19d").show("fade",10)},1000)
            setTimeout(function(){$("#animacao-19d").hide("fade",10)},1050)
            setTimeout(function(){$("#animacao-20d").show("fade",10)},1050)
            setTimeout(function(){$("#animacao-20d").hide("fade",10)},1100)
            setTimeout(function(){$("#animacao-21d").show("fade",10)},1100)
            setTimeout(function(){$("#animacao-21d").hide("fade",10)},1150)
            setTimeout(function(){$("#animacao-22d").show("fade",10)},1150)
            setTimeout(function(){$("#animacao-22d").hide("fade",10)},1200)
            setTimeout(function(){$("#animacao-23d").show("fade",10)},1200)
            setTimeout(function(){$("#animacao-23d").hide("fade",10)},1250)
            setTimeout(function(){$("#animacao-24d").show("fade",10)},1250)
            setTimeout(function(){$("#animacao-24d").hide("fade",10)},1300)
            setTimeout(function(){$("#animacao-25d").show("fade",10)},1300)
            setTimeout(function(){$("#animacao-25d").hide("fade",10)},1350)
            setTimeout(function(){$("#animacao-26d").show("fade",10)},1350)
            setTimeout(function(){$("#animacao-26d").hide("fade",10)},1400)
            setTimeout(function(){$("#animacao-27d").show("fade",10)},1400)
            setTimeout(function(){$("#animacao-27d").hide("fade",10)},1450)
            setTimeout(function(){$("#animacao-28d").show("fade",10)},1450)
            setTimeout(function(){$("#animacao-28d").hide("fade",10)},1500)
            setTimeout(function(){$("#animacao-29d").show("fade",10)},1500) 
            
    }



    function goleiroEsquerda() {
            setTimeout(function(){$("#score50-e").show("fade",10)},0)
            setTimeout(function(){$("#score100-e").show("fade",10)},0)
            setTimeout(function(){$("#score70-e").show("fade",10)},1100)
            setTimeout(function(){$("#score30-e").show("fade",10)},750)
            setTimeout(function(){$("#score30-e2").show("fade",10)},1100)
            setTimeout(function(){$("#defende").show("fade",10)},100)
            setTimeout(function(){$("#defende").hide("fade",10)},1000)
            setTimeout(function(){$("#score30-e3").show("fade",10)},0)
            setTimeout(function(){$("#score70-e2").show("fade",10)},0)
            setTimeout(function(){$("#score30-e3").hide("fade",10)},650)
            setTimeout(function(){$("#score70-e2").hide("fade",10)},850)


            setTimeout(function(){$("#animacao-1e").show("fade",10)},100)
            setTimeout(function(){$("#animacao-1e").hide("fade",10)},150)
            setTimeout(function(){$("#animacao-2e").show("fade",10)},150)
            setTimeout(function(){$("#animacao-2e").hide("fade",10)},200)
            setTimeout(function(){$("#animacao-3e").show("fade",10)},200)
            setTimeout(function(){$("#animacao-3e").hide("fade",10)},250)
            setTimeout(function(){$("#animacao-4e").show("fade",10)},250)
            setTimeout(function(){$("#animacao-4e").hide("fade",10)},300)
            setTimeout(function(){$("#animacao-5e").show("fade",10)},300)
            setTimeout(function(){$("#animacao-5e").hide("fade",10)},350)
            setTimeout(function(){$("#animacao-6e").show("fade",10)},350)
            setTimeout(function(){$("#animacao-6e").hide("fade",10)},400)
            setTimeout(function(){$("#animacao-7e").show("fade",10)},400)
            setTimeout(function(){$("#animacao-7e").hide("fade",10)},450)
            setTimeout(function(){$("#animacao-8e").show("fade",10)},450)
            setTimeout(function(){$("#animacao-8e").hide("fade",10)},500)
            setTimeout(function(){$("#animacao-9e").show("fade",10)},500)
            setTimeout(function(){$("#animacao-9e").hide("fade",10)},550)
            setTimeout(function(){$("#animacao-10e").show("fade",10)},550)
            setTimeout(function(){$("#animacao-10e").hide("fade",10)},600)
            setTimeout(function(){$("#animacao-11e").show("fade",10)},600)
            setTimeout(function(){$("#animacao-11e").hide("fade",10)},650)
            setTimeout(function(){$("#animacao-12e").show("fade",10)},650)
            setTimeout(function(){$("#animacao-12e").hide("fade",10)},700)
            setTimeout(function(){$("#animacao-13e").show("fade",10)},700)
            setTimeout(function(){$("#animacao-13e").hide("fade",10)},750)
            setTimeout(function(){$("#animacao-14e").show("fade",10)},750)
            setTimeout(function(){$("#animacao-14e").hide("fade",10)},800)
            setTimeout(function(){$("#animacao-15e").show("fade",10)},800)
            setTimeout(function(){$("#animacao-15e").hide("fade",10)},850)
            setTimeout(function(){$("#animacao-16e").show("fade",10)},850)
            setTimeout(function(){$("#animacao-16e").hide("fade",10)},900)
            setTimeout(function(){$("#animacao-17e").show("fade",10)},900)
            setTimeout(function(){$("#animacao-17e").hide("fade",10)},950)
            setTimeout(function(){$("#animacao-18e").show("fade",10)},950)
            setTimeout(function(){$("#animacao-18e").hide("fade",10)},1000)
            setTimeout(function(){$("#animacao-19e").show("fade",10)},1000)
            setTimeout(function(){$("#animacao-19e").hide("fade",10)},1050)
            setTimeout(function(){$("#animacao-20e").show("fade",10)},1050)
            setTimeout(function(){$("#animacao-20e").hide("fade",10)},1100)
            setTimeout(function(){$("#animacao-21e").show("fade",10)},1100)
            setTimeout(function(){$("#animacao-21e").hide("fade",10)},1150)
            setTimeout(function(){$("#animacao-22e").show("fade",10)},1150)
            setTimeout(function(){$("#animacao-22e").hide("fade",10)},1200)
            setTimeout(function(){$("#animacao-23e").show("fade",10)},1200)
            setTimeout(function(){$("#animacao-23e").hide("fade",10)},1250)
            setTimeout(function(){$("#animacao-24e").show("fade",10)},1250)
            setTimeout(function(){$("#animacao-24e").hide("fade",10)},1300)
            setTimeout(function(){$("#animacao-25e").show("fade",10)},1300)
            setTimeout(function(){$("#animacao-25e").hide("fade",10)},1350)
            setTimeout(function(){$("#animacao-26e").show("fade",10)},1350)
            setTimeout(function(){$("#animacao-26e").hide("fade",10)},1400)
            setTimeout(function(){$("#animacao-27e").show("fade",10)},1400)
            setTimeout(function(){$("#animacao-27e").hide("fade",10)},1450)
            setTimeout(function(){$("#animacao-28e").show("fade",10)},1450)
            setTimeout(function(){$("#animacao-28e").hide("fade",10)},1500)
            setTimeout(function(){$("#animacao-29e").show("fade",10)},1500)    
    }

    function sumirGoleiroPulo() {
        setTimeout(function(){$("#animacao-29e").hide("fade",100)},1000)
        setTimeout(function(){$("#animacao-29d").hide("fade",100)},1000)
        setTimeout(function(){$("#animacao-18bd").hide("fade",1000)},1000)
        setTimeout(function(){$("#animacao-18be").hide("fade",1000)},1000)
        setTimeout(function(){$("#animacao-21cc").hide("fade",1000)},1000)
        setTimeout(function(){$("#animacao-18c").hide("fade",1000)},1000)
        
    }

    function limparMapeamento() {
        setTimeout(function(){$("#trave-direita-bd").hide("fade",10)},1200)
        setTimeout(function(){$("#fora-bd").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-bd").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-bd").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-bd2").hide("fade",10)},1200)

        setTimeout(function(){$("#score70-bd3").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-bd3").hide("fade",10)},1200)

        
        setTimeout(function(){$("#score70-be3").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-be3").hide("fade",10)},1200)

        setTimeout(function(){$("#trave-esquerda-be").hide("fade",10)},1200)
        setTimeout(function(){$("#fora-be").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-be").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-be").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-be2").hide("fade",10)},1200)

        setTimeout(function(){$("#score100-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score50-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e2").hide("fade",10)},1200)



        setTimeout(function(){$("#score50-d").hide("fade",10)},1200)
        setTimeout(function(){$("#score100-d").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-d").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-d").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-d2").hide("fade",10)},1200)
        setTimeout(function(){$("#defende-d").hide("fade",10)},1200)
        setTimeout(function(){$("#defende-d").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-d3").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-d2").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-d3").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-d2").hide("fade",10)},1200)



        setTimeout(function(){$("#score50-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score100-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e2").hide("fade",10)},1200)
        setTimeout(function(){$("#defende-e").hide("fade",10)},1200)
        setTimeout(function(){$("#defende-e").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e3").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-e2").hide("fade",10)},1200)
        setTimeout(function(){$("#score30-e3").hide("fade",10)},1200)
        setTimeout(function(){$("#score70-e2").hide("fade",10)},1200)

        setTimeout(function(){$("#score50-cc").hide("fade",10)},1200)

        setTimeout(function(){$("#score30-c").hide("fade",10)},1200)
        setTimeout(function(){$("#score50-c").hide("fade",10)},1200)
    }

    function animacaoGol(){
        setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GoOoooool";
            }, 100);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooOooool";
            }, 200);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooOoool";
            }, 300);
            
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooooOool";
            }, 400);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooooOol";
            }, 500);

            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooooooOl";
            }, 600);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GOooooool";
            }, 700);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GoOoooool";
            }, 800);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooOooool";
            }, 900);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooOoool";
            }, 1000);
            
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooooOool";
            }, 1100);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooooOol";
            }, 1200);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GOooooool";
            }, 1300);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GoOoooool";
            }, 1400);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooOooool";
            }, 1500);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooOoool";
            }, 1600);
            
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooooOool";
            }, 1700);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GoooooOol";
            }, 1800);

            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooooooOl";
            }, 1900);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GOooooool";
            }, 2000);
            setTimeout(function() {
            document.getElementById("txtgol").innerHTML = "GoOoooool";
            }, 2100);
            setTimeout(function() {
                document.getElementById("txtgol").innerHTML = "GooOooool";
            }, 2200);

    }

</script>