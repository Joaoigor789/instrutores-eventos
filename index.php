<?php
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda RCC - Eventos Oficiais</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <span class="rcc-logo">RCC</span>
            </div>
            <span class="brand-sub">Agenda Oficial</span>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li class="active">
                    <a href="index.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Agenda</span>
                    </a>
                </li>
                <li>
                    <a href="pages/galeria.php">
                        <i class="fas fa-images"></i>
                        <span>Galeria</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="btnExportar">
                        <i class="fas fa-download"></i>
                        <span>Exportar</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="btnNotificacoes">
                        <i class="fas fa-bell"></i>
                        <span>Notificações</span>
                        <span class="badge-sidebar">3</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <img src="assets/img/avatar-default.png" alt="Avatar" class="avatar">
                <div>
                    <span class="user-name">Policial RCC</span>
                    <span class="user-role">Ativo</span>
                </div>
            </div>
        </div>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Agenda <span class="subtitle">Eventos RCC</span></h1>
            </div>
            <div class="header-right">
                <div class="header-date" id="currentDate">
                    <i class="fas fa-calendar-day"></i>
                    <span>Carregando...</span>
                </div>
                <div class="notifications" id="notifIcon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </div>
            </div>
        </header>

       
        <div class="filters-bar">
            <div class="filter-group">
                <button class="filter-btn active" data-filter="todos">
                    <i class="fas fa-th-list"></i> Todos
                </button>
                <button class="filter-btn" data-filter="formatura">
                    <i class="fas fa-graduation-cap"></i> Formaturas
                </button>
                <button class="filter-btn" data-filter="treinamento">
                    <i class="fas fa-dumbbell"></i> Treinamentos
                </button>
                <button class="filter-btn" data-filter="reuniao">
                    <i class="fas fa-users"></i> Reuniões
                </button>
                <button class="filter-btn" data-filter="confraternizacao">
                    <i class="fas fa-glass-cheers"></i> Confraternizações
                </button>
                <button class="filter-btn" data-filter="outros">
                    <i class="fas fa-ellipsis-h"></i> Outros
                </button>
            </div>
            <div class="view-options">
                <button class="view-btn active" data-view="mes">
                    <i class="fas fa-calendar-alt"></i> Mês
                </button>
                <button class="view-btn" data-view="semana">
                    <i class="fas fa-calendar-week"></i> Semana
                </button>
                <button class="view-btn" data-view="lista">
                    <i class="fas fa-list"></i> Lista
                </button>
            </div>
        </div>

       
        <section class="calendar-section">
            <div class="calendar-header">
                <button class="month-nav" id="prevMonth">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <h2 id="monthYear">Agosto 2024</h2>
                <button class="month-nav" id="nextMonth">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <button class="btn-hoje" id="btnHoje">
                    <i class="fas fa-calendar-check"></i> Hoje
                </button>
            </div>

            <div class="calendar-grid">
                <div class="calendar-weekdays">
                    <span>Dom</span>
                    <span>Seg</span>
                    <span>Ter</span>
                    <span>Qua</span>
                    <span>Qui</span>
                    <span>Sex</span>
                    <span>Sáb</span>
                </div>
                <div class="calendar-days" id="calendarDays">
                   
                </div>
            </div>
        </section>

        
        <section class="upcoming-events">
            <div class="section-header">
                <h3><i class="fas fa-clock"></i> Próximos Eventos</h3>
                <a href="#" class="see-all">Ver todos →</a>
            </div>
            <div class="events-list" id="upcomingEvents">
                
            </div>
        </section>

      
        <section class="quick-inscricao">
            <div class="inscricao-card">
                <div class="inscricao-icon">
                    <i class="fas fa-pencil-alt"></i>
                </div>
                <div class="inscricao-text">
                    <h4>Inscreva-se em um evento</h4>
                    <p>Participe dos próximos eventos da RCC</p>
                </div>
                <button class="btn-inscrever" id="btnInscricao">
                    <i class="fas fa-check-circle"></i> Inscrever-se
                </button>
            </div>
        </section>

        <?php include 'includes/footer.php'; ?>

    </main>

    
    <div class="modal-overlay" id="modalInscricao">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-pencil-alt"></i> Inscrição em Evento</h2>
                <button class="modal-close" id="modalClose">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formInscricao">
                    <div class="form-group">
                        <label>Selecione o Evento</label>
                        <select id="selectEvento" required>
                            <option value="">-- Selecione um evento --</option>
                            <option value="1">Formatura de Soldados - 15/08</option>
                            <option value="2">Treinamento Tático - 20/08</option>
                            <option value="3">Reunião de Instrutores - 22/08</option>
                            <option value="4">Confraternização RCC - 30/08</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Seu Nome</label>
                        <input type="text" id="inputNome" placeholder="Digite seu nome completo" required>
                    </div>
                    <div class="form-group">
                        <label>Seu E-mail</label>
                        <input type="email" id="inputEmail" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Patente</label>
                        <select id="inputPatente">
                            <option value="soldado">Soldado</option>
                            <option value="cabo">Cabo</option>
                            <option value="sargento">Sargento</option>
                            <option value="tenente">Tenente</option>
                            <option value="capitao">Capitão</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Observações</label>
                        <textarea id="inputObs" placeholder="Alguma observação?"></textarea>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check"></i> Confirmar Inscrição
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <div class="modal-overlay" id="modalNotificacoes">
        <div class="modal-content modal-notificacoes">
            <div class="modal-header">
                <h2><i class="fas fa-bell"></i> Notificações</h2>
                <button class="modal-close" id="notifClose">&times;</button>
            </div>
            <div class="modal-body">
                <div class="notificacao-item nao-lida">
                    <div class="notif-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div class="notif-text">
                        <p><strong>Novo evento:</strong> Formatura de Soldados</p>
                        <span>15 de Agosto às 19h</span>
                    </div>
                    <span class="notif-time">há 2h</span>
                </div>
                <div class="notificacao-item nao-lida">
                    <div class="notif-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="notif-text">
                        <p><strong>Lembrete:</strong> Treinamento Tático amanhã</p>
                        <span>Não esqueça de confirmar presença</span>
                    </div>
                    <span class="notif-time">há 5h</span>
                </div>
                <div class="notificacao-item nao-lida">
                    <div class="notif-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="notif-text">
                        <p><strong>Inscrição confirmada:</strong> Reunião de Instrutores</p>
                        <span>Você está confirmado para o dia 22/08</span>
                    </div>
                    <span class="notif-time">há 1d</span>
                </div>
                <div class="notificacao-item lida">
                    <div class="notif-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <div class="notif-text">
                        <p><strong>Galeria atualizada:</strong> Fotos da Confraternização</p>
                        <span>Veja as fotos do último evento</span>
                    </div>
                    <span class="notif-time">há 3d</span>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>