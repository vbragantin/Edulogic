<?php

$paginaAtiva = $paginaAtiva ?? '';

?>

<aside class="sidebar edulogic-sidebar">

    <div class="sidebar-logo">

        <div class="logo-icon">
            {}
        </div>

        <div class="logo-texto">
            <strong>EduLogic</strong>
        </div>

    </div>


    <nav class="sidebar-menu">

        <a
            href="../aluno/dashboard-aluno-v2.php"
            class="menu-item <?= $paginaAtiva === 'dashboard' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>


        <a
            href="../aluno/dashboard-aluno-v2.php#trilha-modulos"
            class="menu-item <?= $paginaAtiva === 'trilha' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-route"></i>
            <span>Minha Trilha</span>
        </a>


        <a
            href="../auth/logout.php"
            class="menu-item"
        >
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Sair</span>
        </a>

    </nav>


    <div class="sidebar-frase">

        <div class="sidebar-linha"></div>

        <p>
            Lógica transforma<br>
            ideias em<br>
            possibilidades.
        </p>

    </div>

</aside>