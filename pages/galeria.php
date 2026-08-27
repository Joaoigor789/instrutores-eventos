<?php
include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RCC - Galeria de Eventos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .gallery-header {
            margin-bottom: 30px;
        }
        
        .gallery-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--azul-escuro);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .gallery-header h1 i {
            color: var(--azul-destaque);
        }
        
        .gallery-header p {
            color: var(--cinza-texto);
            margin-top: 6px;
        }

        .gallery-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        
        .gallery-filter {
            padding: 10px 22px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            background: var(--branco);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--cinza-texto);
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        .gallery-filter:hover {
            border-color: var(--azul-destaque);
            color: var(--azul-destaque);
        }
        
        .gallery-filter.active {
            background: var(--azul-escuro);
            color: var(--branco);
            border-color: var(--azul-escuro);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        
        .gallery-card {
            background: var(--branco);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .gallery-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(10, 22, 40, 0.15);
        }
        
        .gallery-card .card-image {
            width: 100%;
            height: 220px;
            background: var(--azul-claro);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--azul-destaque);
            position: relative;
            overflow: hidden;
        }
        
        .gallery-card .card-image .image-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        
        .gallery-card .card-image .image-placeholder span {
            font-size: 0.8rem;
            color: var(--cinza-texto);
            font-weight: 500;
        }
        
        .gallery-card .card-image .event-tag-overlay {
            position: absolute;
            top: 14px;
            left: 14px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 20px;
            background: var(--azul-escuro);
            color: var(--branco);
        }
        
        .gallery-card .card-body {
            padding: 18px 20px 20px;
        }
        
        .gallery-card .card-body h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--azul-escuro);
            margin-bottom: 4px;
        }
        
        .gallery-card .card-body .card-date {
            font-size: 0.8rem;
            color: var(--cinza-texto);
            margin-bottom: 8px;
        }
        
        .gallery-card .card-body .card-date i {
            margin-right: 6px;
        }
        
        .gallery-card .card-body p {
            font-size: 0.85rem;
            color: var(--cinza-texto);
            line-height: 1.5;
            margin-bottom: 14px;
        }
        
        .gallery-card .card-body .card-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-gallery {
            padding: 8px 18px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .btn-view {
            background: var(--azul-escuro);
            color: var(--branco);
        }
        
        .btn-view:hover {
            background: var(--azul-medio);
            transform: scale(1.02);
        }
        
        .btn-like {
            background: var(--cinza-claro);
            color: var(--cinza-texto);
        }
        
        .btn-like:hover {
            background: #fce4ec;
            color: #e91e63;
        }
        
        .btn-like.liked {
            background: #fce4ec;
            color: #e91e63;
        }

        .gallery-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: var(--branco);
            padding: 20px 24px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            text-align: center;
        }
        
        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--azul-escuro);
        }
        
        .stat-card .stat-label {
            font-size: 0.8rem;
            color: var(--cinza-texto);
        }
        
        .stat-card .stat-icon {
            font-size: 1.5rem;
            color: var(--azul-destaque);
            margin-bottom: 6px;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 22, 40, 0.85);
            backdrop-filter: blur(6px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: var(--branco);
            border-radius: 20px;
            max-width: 700px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalFade 0.35s ease;
            box-shadow: 0 25px 60px rgba(10, 22, 40, 0.5);
        }
        
        @keyframes modalFade {
            from { transform: translateY(-30px) scale(0.96); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }
        
        .modal-header {
            background: var(--azul-escuro);
            padding: 20px 28px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            color: var(--branco);
            font-size: 1.1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-header h2 i {
            color: var(--azul-destaque);
        }
        
        .modal-close {
            background: rgba(255,255,255,0.1);
            border: none;
            color: var(--branco);
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-close:hover {
            background: rgba(255,255,255,0.2);
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 28px 30px 30px;
        }
        
        .modal-body .modal-image {
            width: 100%;
            height: 300px;
            background: var(--azul-claro);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: var(--azul-destaque);
            margin-bottom: 16px;
        }
        
        .modal-body .modal-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        
        .modal-body .modal-info span {
            font-size: 0.85rem;
            color: var(--cinza-texto);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .modal-body .modal-info span i {
            color: var(--azul-destaque);
        }
        
        .modal-body .modal-description {
            font-size: 0.9rem;
            color: var(--cinza-texto);
            line-height: 1.6;
        }
        
        .modal-body .modal-description strong {
            color: var(--azul-escuro);
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            .gallery-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            .gallery-filters {
                justify-content: center;
            }
            .gallery-filter {
                padding: 8px 16px;
                font-size: 0.75rem;
            }
            .modal-content {
                margin: 10px;
                border-radius: 16px;
            }
            .modal-body .modal-image {
                height: 200px;
                font-size: 3.5rem;
            }
        }

        @media (max-width: 480px) {
            .gallery-stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            .stat-card .stat-number {
                font-size: 1.5rem;
            }
        }
    </style>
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
                <li>
                    <a href="../index.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Agenda</span>
                    </a>
                </li>
                <li class="active">
                    <a href="galeria.php">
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
                <img src="../assets/img/avatar-default.png" alt="Avatar" class="avatar">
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
                <h1>Galeria <span class="subtitle">Eventos RCC</span></h1>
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

        <div class="gallery-header">
            <h1><i class="fas fa-images"></i> Galeria de Eventos</h1>
            <p>Reviva os melhores momentos da RCC através das fotos dos nossos eventos</p>
        </div>

        <div class="gallery-stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-images"></i></div>
                <div class="stat-number">24</div>
                <div class="stat-label">Fotos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-number">8</div>
                <div class="stat-label">Eventos</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-heart"></i></div>
                <div class="stat-number">156</div>
                <div class="stat-label">Curtidas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-eye"></i></div>
                <div class="stat-number">1.2k</div>
                <div class="stat-label">Visualizações</div>
            </div>
        </div>

        <div class="gallery-filters">
            <button class="gallery-filter active" data-filter="todos">Todos</button>
            <button class="gallery-filter" data-filter="formatura">Formaturas</button>
            <button class="gallery-filter" data-filter="treinamento">Treinamentos</button>
            <button class="gallery-filter" data-filter="reuniao">Reuniões</button>
            <button class="gallery-filter" data-filter="confraternizacao">Confraternizações</button>
        </div>

        <div class="gallery-grid" id="galleryGrid">
        </div>

        <footer class="dashboard-footer">
            <p>&copy; <?php echo date('Y'); ?> RCC - Agenda Oficial. Todos os direitos reservados.</p>
            <p>Desenvolvido por tioash</p>
        </footer>

    </main>

    <div class="modal-overlay" id="modalGaleria">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-image"></i> <span id="modalTitle">Evento</span></h2>
                <button class="modal-close" id="modalClose">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-image" id="modalImage">
                    <i class="fas fa-camera"></i>
                </div>
                <div class="modal-info">
                    <span><i class="fas fa-calendar-alt"></i> <span id="modalDate">15/08/2024</span></span>
                    <span><i class="fas fa-tag"></i> <span id="modalTag">Formatura</span></span>
                    <span><i class="fas fa-heart"></i> <span id="modalLikes">12 curtidas</span></span>
                </div>
                <div class="modal-description" id="modalDescription">
                    <strong>Descrição:</strong><br>
                    <span id="modalDescText">Evento realizado no Batalhão Central com a presença de todos os instrutores.</span>
                </div>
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
                    <div class="notif-icon"><i class="fas fa-image"></i></div>
                    <div class="notif-text">
                        <p><strong>Nova foto adicionada:</strong> Formatura de Soldados</p>
                        <span>Veja as novas fotos do evento</span>
                    </div>
                    <span class="notif-time">há 1h</span>
                </div>
                <div class="notificacao-item nao-lida">
                    <div class="notif-icon"><i class="fas fa-heart"></i></div>
                    <div class="notif-text">
                        <p><strong>Sua foto recebeu 5 curtidas!</strong></p>
                        <span>Confira as interações na sua foto</span>
                    </div>
                    <span class="notif-time">há 3h</span>
                </div>
                <div class="notificacao-item nao-lida">
                    <div class="notif-icon"><i class="fas fa-calendar-plus"></i></div>
                    <div class="notif-text">
                        <p><strong>Novo evento:</strong> Confraternização RCC</p>
                        <span>Fotos serão postadas em breve</span>
                    </div>
                    <span class="notif-time">há 1d</span>
                </div>
                <div class="notificacao-item lida">
                    <div class="notif-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="notif-text">
                        <p><strong>Galeria atualizada:</strong> Treinamento Tático</p>
                        <span>Fotos já disponíveis para visualização</span>
                    </div>
                    <span class="notif-time">há 3d</span>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const hoje = new Date();
        const dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
        const meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        document.querySelector('.header-date span').textContent = `${dias[hoje.getDay()]}, ${hoje.getDate()} de ${meses[hoje.getMonth()]} de ${hoje.getFullYear()}`;

        const galeriaData = [
            {
                id: 1,
                title: 'Formatura de Soldados - Turma 2024',
                date: '15/08/2024',
                tag: 'formatura',
                tagLabel: 'Formatura',
                icon: 'fa-graduation-cap',
                description: 'Cerimônia de formatura da turma de soldados 2024, realizada no Batalhão Central com a presença de familiares e instrutores.',
                likes: 28,
                images: 6
            },
            {
                id: 2,
                title: 'Treinamento Tático Avançado',
                date: '20/08/2024',
                tag: 'treinamento',
                tagLabel: 'Treinamento',
                icon: 'fa-dumbbell',
                description: 'Treinamento de técnicas avançadas de abordagem e combate, conduzido pelos instrutores da CETT.',
                likes: 19,
                images: 4
            },
            {
                id: 3,
                title: 'Reunião de Instrutores - Planejamento 2024',
                date: '22/08/2024',
                tag: 'reuniao',
                tagLabel: 'Reunião',
                icon: 'fa-users',
                description: 'Reunião anual dos instrutores para planejamento das atividades e cursos do segundo semestre de 2024.',
                likes: 14,
                images: 3
            },
            {
                id: 4,
                title: 'Confraternização RCC - Festa de Meio de Ano',
                date: '30/08/2024',
                tag: 'confraternizacao',
                tagLabel: 'Confraternização',
                icon: 'fa-glass-cheers',
                description: 'Confraternização de meio de ano da RCC, com música, comida e integração entre todos os departamentos.',
                likes: 35,
                images: 8
            },
            {
                id: 5,
                title: 'Formatura de Cabos - Turma 2024',
                date: '05/09/2024',
                tag: 'formatura',
                tagLabel: 'Formatura',
                icon: 'fa-graduation-cap',
                description: 'Cerimônia de formatura da turma de cabos, marcando a ascensão de novos líderes na instituição.',
                likes: 22,
                images: 5
            },
            {
                id: 6,
                title: 'Treinamento de Liderança',
                date: '12/09/2024',
                tag: 'treinamento',
                tagLabel: 'Treinamento',
                icon: 'fa-dumbbell',
                description: 'Treinamento focado em desenvolver habilidades de liderança e gestão de equipes para os novos cabos.',
                likes: 16,
                images: 4
            },
            {
                id: 7,
                title: 'Reunião Geral da RCC',
                date: '20/09/2024',
                tag: 'reuniao',
                tagLabel: 'Reunião',
                icon: 'fa-users',
                description: 'Reunião geral com todos os departamentos para alinhamento de metas e objetivos da instituição.',
                likes: 18,
                images: 3
            },
            {
                id: 8,
                title: 'Aniversário da RCC - 17 Anos',
                date: '10/10/2024',
                tag: 'confraternizacao',
                tagLabel: 'Confraternização',
                icon: 'fa-glass-cheers',
                description: 'Celebração dos 17 anos da RCC, com homenagens aos fundadores e momentos marcantes da história.',
                likes: 42,
                images: 9
            }
        ];

        function renderGallery(filter = 'todos') {
            const grid = document.getElementById('galleryGrid');
            let items = galeriaData;

            if (filter !== 'todos') {
                items = items.filter(item => item.tag === filter);
            }

            if (items.length === 0) {
                grid.innerHTML = `
                    <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--cinza-texto);">
                        <i class="fas fa-images" style="font-size:4rem;color:#dce3ed;margin-bottom:16px;display:block;"></i>
                        <h3 style="color:var(--azul-escuro);">Nenhuma foto encontrada</h3>
                        <p>Não há eventos desta categoria na galeria.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = items.map(item => `
                <div class="gallery-card" data-tag="${item.tag}">
                    <div class="card-image" style="background: linear-gradient(135deg, var(--azul-claro), #dce3ed);">
                        <div class="image-placeholder">
                            <i class="fas ${item.icon}"></i>
                            <span>${item.images} fotos</span>
                        </div>
                        <span class="event-tag-overlay">${item.tagLabel}</span>
                    </div>
                    <div class="card-body">
                        <h3>${item.title}</h3>
                        <div class="card-date"><i class="fas fa-calendar-alt"></i> ${item.date}</div>
                        <p>${item.description.substring(0, 80)}${item.description.length > 80 ? '...' : ''}</p>
                        <div class="card-actions">
                            <button class="btn-gallery btn-view" onclick="openModal(${item.id})">
                                <i class="fas fa-eye"></i> Ver
                            </button>
                            <button class="btn-gallery btn-like" onclick="likePhoto(${item.id}, this)">
                                <i class="fas fa-heart"></i> <span>${item.likes}</span>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        renderGallery('todos');

        window.openModal = function(id) {
            const item = galeriaData.find(i => i.id === id);
            if (!item) return;

            const modal = document.getElementById('modalGaleria');
            document.getElementById('modalTitle').textContent = item.title;
            document.getElementById('modalDate').textContent = item.date;
            document.getElementById('modalTag').textContent = item.tagLabel;
            document.getElementById('modalLikes').textContent = `${item.likes} curtidas`;
            document.getElementById('modalDescText').textContent = item.description;

            const imageDiv = document.getElementById('modalImage');
            imageDiv.innerHTML = `<i class="fas ${item.icon}"></i>`;
            imageDiv.style.background = 'linear-gradient(135deg, var(--azul-claro), #dce3ed)';

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.likePhoto = function(id, button) {
            const item = galeriaData.find(i => i.id === id);
            if (!item) return;

            const isLiked = button.classList.contains('liked');
            if (isLiked) {
                item.likes--;
                button.classList.remove('liked');
            } else {
                item.likes++;
                button.classList.add('liked');
            }
            button.querySelector('span').textContent = item.likes;

            const modalLikes = document.getElementById('modalLikes');
            if (modalLikes) {
                modalLikes.textContent = `${item.likes} curtidas`;
            }
        };

        document.getElementById('modalClose').addEventListener('click', function() {
            document.getElementById('modalGaleria').classList.remove('active');
            document.body.style.overflow = '';
        });

        document.getElementById('modalGaleria').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        document.getElementById('notifIcon').addEventListener('click', function() {
            document.getElementById('modalNotificacoes').classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        document.getElementById('notifClose').addEventListener('click', function() {
            document.getElementById('modalNotificacoes').classList.remove('active');
            document.body.style.overflow = '';
        });

        document.getElementById('modalNotificacoes').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        document.getElementById('btnExportar').addEventListener('click', function(e) {
            e.preventDefault();
            alert(' Exportando galeria...\n\nAs fotos serão compactadas em um arquivo ZIP para download.');
        });

        document.getElementById('menuToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('open');
        });

        const filterBtns = document.querySelectorAll('.gallery-filter');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                renderGallery(this.dataset.filter);
            });
        });

        console.log(' Galeria RCC carregada com sucesso!');
        console.log(` ${galeriaData.length} eventos cadastrados.`);

    });
    </script>

</body>
</html>