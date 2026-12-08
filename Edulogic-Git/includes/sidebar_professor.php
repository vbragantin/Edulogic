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
            href="../professor/dashboard-professor.php"
            class="menu-item <?= $paginaAtiva === 'dashboard' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>


        <a
            href="../professor/gerenciar_trilha.php"
            class="menu-item <?= $paginaAtiva === 'trilha' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-route"></i>
            <span>Gerenciar Trilha</span>
        </a>


        <a
            href="../professor/alunos.php"
            class="menu-item <?= $paginaAtiva === 'alunos' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-user-graduate"></i>
            <span>Alunos</span>
        </a>


        <a
            href="../professor/relatorios.php"
            class="menu-item <?= $paginaAtiva === 'relatorios' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-chart-column"></i>
            <span>Relatórios</span>
        </a>


        <a
            href="../professor/turmas.php"
            class="menu-item <?= $paginaAtiva === 'turmas' ? 'ativo' : '' ?>"
        >
            <i class="fa-solid fa-users"></i>
            <span>Minhas Turmas</span>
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