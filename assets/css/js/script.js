document.addEventListener('DOMContentLoaded', function() {

  
    const hoje = new Date();
    let mesAtual = hoje.getMonth();
    let anoAtual = hoje.getFullYear();

    function atualizarDataHeader() {
        const dataHeader = document.querySelector('.header-date span');
        const dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
        const meses = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        dataHeader.textContent = `${dias[hoje.getDay()]}, ${hoje.getDate()} de ${meses[hoje.getMonth()]} de ${hoje.getFullYear()}`;
    }
    atualizarDataHeader();

  
    const eventos = {
        '2024-08-15': ['formatura', 'Formatura de Soldados', '19:00 - Batalhão Central'],
        '2024-08-20': ['treinamento', 'Treinamento Tático', '14:00 - Campo de Treino'],
        '2024-08-22': ['reuniao', 'Reunião de Instrutores', '10:00 - Sala de Reuniões'],
        '2024-08-30': ['confraternizacao', 'Confraternização RCC', '20:00 - Área de Lazer'],
        '2024-09-05': ['formatura', 'Formatura de Cabos', '19:00 - Batalhão Central'],
        '2024-09-12': ['treinamento', 'Treinamento Avançado', '08:00 - Campo de Treino'],
        '2024-09-20': ['reuniao', 'Reunião Geral da RCC', '15:00 - Auditório'],
        '2024-10-10': ['confraternizacao', 'Festa de Aniversário da RCC', '20:00 - Área de Lazer'],
    };

    function renderCalendar(month, year) {
        const monthNames = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        document.getElementById('monthYear').textContent = `${monthNames[month]} ${year}`;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        const grid = document.getElementById('calendarDays');
        grid.innerHTML = '';

        for (let i = firstDay - 1; i >= 0; i--) {
            const day = daysInPrevMonth - i;
            const div = document.createElement('div');
            div.className = 'calendar-day other-month';
            div.textContent = day;
            grid.appendChild(div);
        }

        const today = new Date();
        for (let d = 1; d <= daysInMonth; d++) {
            const div = document.createElement('div');
            div.className = 'calendar-day';
            div.textContent = d;

            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            if (eventos[dateStr]) {
                div.classList.add('has-event');
                const dot = document.createElement('span');
                dot.className = 'event-dot';
                div.appendChild(dot);
                div.title = `${eventos[dateStr][1]} - ${eventos[dateStr][2]}`;
                div.style.cursor = 'pointer';
                div.addEventListener('click', function() {
                    alert(`📅 ${eventos[dateStr][1]}\n🕐 ${eventos[dateStr][2]}\n\nClique em "Inscrever-se" para participar!`);
                });
            }

            if (d === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                div.classList.add('today');
            }

            grid.appendChild(div);
        }

        const remaining = 42 - (firstDay + daysInMonth);
        for (let d = 1; d <= remaining; d++) {
            const div = document.createElement('div');
            div.className = 'calendar-day other-month';
            div.textContent = d;
            grid.appendChild(div);
        }
    }

    renderCalendar(mesAtual, anoAtual);

    document.getElementById('prevMonth').addEventListener('click', function() {
        mesAtual--;
        if (mesAtual < 0) { mesAtual = 11; anoAtual--; }
        renderCalendar(mesAtual, anoAtual);
    });

    document.getElementById('nextMonth').addEventListener('click', function() {
        mesAtual++;
        if (mesAtual > 11) { mesAtual = 0; anoAtual++; }
        renderCalendar(mesAtual, anoAtual);
    });

    document.getElementById('btnHoje').addEventListener('click', function() {
        const hoje = new Date();
        mesAtual = hoje.getMonth();
        anoAtual = hoje.getFullYear();
        renderCalendar(mesAtual, anoAtual);
    });

    function renderUpcomingEvents() {
        const container = document.getElementById('upcomingEvents');
        const eventsList = [
            { date: '15/08', day: '15', month: 'Ago', title: 'Formatura de Soldados', tag: 'formatura', tagLabel: 'Formatura', time: '19:00', status: 'inscrito', statusLabel: 'Inscrito' },
            { date: '20/08', day: '20', month: 'Ago', title: 'Treinamento Tático', tag: 'treinamento', tagLabel: 'Treinamento', time: '14:00', status: 'disponivel', statusLabel: 'Disponível' },
            { date: '22/08', day: '22', month: 'Ago', title: 'Reunião de Instrutores', tag: 'reuniao', tagLabel: 'Reunião', time: '10:00', status: 'disponivel', statusLabel: 'Disponível' },
            { date: '30/08', day: '30', month: 'Ago', title: 'Confraternização RCC', tag: 'confraternizacao', tagLabel: 'Confraternização', time: '20:00', status: 'lotado', statusLabel: 'Lotado' },
        ];

        container.innerHTML = eventsList.map(event => `
            <div class="event-item">
                <div class="event-date-box">
                    <span class="day">${event.day}</span>
                    <span class="month">${event.month}</span>
                </div>
                <div class="event-info">
                    <h4>${event.title}</h4>
                    <p>🕐 ${event.time}</p>
                </div>
                <span class="event-tag ${event.tag}">${event.tagLabel}</span>
                <span class="event-status ${event.status}">${event.statusLabel}</span>
            </div>
        `).join('');
    }
    renderUpcomingEvents();

    
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            const items = document.querySelectorAll('.event-item');
            items.forEach(item => {
                const tag = item.querySelector('.event-tag');
                if (filter === 'todos' || tag.classList.contains(filter)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    const viewBtns = document.querySelectorAll('.view-btn');
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            viewBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const view = this.dataset.view;
            const calendar = document.querySelector('.calendar-grid');
            if (view === 'lista') {
                calendar.style.display = 'none';
                document.querySelector('.calendar-header h2').textContent = 'Lista de Eventos';
            } else {
                calendar.style.display = 'block';
                document.querySelector('.calendar-header h2').textContent = document.getElementById('monthYear').textContent;
                if (view === 'semana') {
                    document.querySelectorAll('.calendar-day').forEach(day => {
                        const dayNum = parseInt(day.textContent);
                        if (dayNum >= 1 && dayNum <= 7) {
                            day.style.display = 'flex';
                        } else {
                            day.style.display = 'none';
                        }
                    });
                } else {
                    document.querySelectorAll('.calendar-day').forEach(day => {
                        day.style.display = 'flex';
                    });
                }
            }
        });
    });

    
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('open');
    });

    
    const modalInscricao = document.getElementById('modalInscricao');
    const modalNotif = document.getElementById('modalNotificacoes');

    document.getElementById('btnInscricao').addEventListener('click', function() {
        modalInscricao.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    document.getElementById('modalClose').addEventListener('click', function() {
        modalInscricao.classList.remove('active');
        document.body.style.overflow = '';
    });

    modalInscricao.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    
    document.getElementById('notifIcon').addEventListener('click', function() {
        modalNotif.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    document.getElementById('notifClose').addEventListener('click', function() {
        modalNotif.classList.remove('active');
        document.body.style.overflow = '';
    });

    modalNotif.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    
    document.getElementById('formInscricao').addEventListener('submit', function(e) {
        e.preventDefault();
        const evento = document.getElementById('selectEvento');
        const nome = document.getElementById('inputNome');
        const email = document.getElementById('inputEmail');

        if (evento.value && nome.value && email.value) {
            alert(` Inscrição confirmada!\n\n Evento: ${evento.options[evento.selectedIndex].text}\n👤 Nome: ${nome.value}\n📧 Email: ${email.value}\n\nVocê receberá um e-mail com os detalhes.`);
            modalInscricao.classList.remove('active');
            document.body.style.overflow = '';
            this.reset();
        } else {
            alert(' Por favor, preencha todos os campos obrigatórios.');
        }
    });

    
    document.getElementById('btnExportar').addEventListener('click', function(e) {
        e.preventDefault();
        alert(' Exportando agenda...\n\nO arquivo será baixado em formato ICS para importar no Google Calendar ou Outlook.');
    });

    
    console.log(' Agenda RCC - Calendário Oficial carregado!');
    console.log(` ${Object.keys(eventos).length} eventos cadastrados.`);
});