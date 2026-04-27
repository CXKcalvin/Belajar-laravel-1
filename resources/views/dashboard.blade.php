<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>NIGHTMARE DASHBOARD | HORROR UI</title>
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts: eerie & modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&family=Creepster&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
<div class="mist"></div>
<div class="dashboard">
    <!-- header section -->
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-skull"></i> NIGHTMARE CTRL</h1>
            <p>• DARK ANALYTICS • SURVEILLANCE •</p>
        </div>
        <div class="date-badge" id="liveDate">
            <i class="fas fa-clock"></i> 
            <span id="dateTimeStr">Loading...</span>
        </div>
    </div>

    <!-- stats cards (horror metrics) -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-eye"></i></div>
            <div class="stat-title">THREAT INDEX</div>
            <div class="stat-value" id="threatValue">97.4</div>
            <div style="font-size:0.7rem;">⚠️ critical level</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-ghost"></i></div>
            <div class="stat-title">ANOMALIES</div>
            <div class="stat-value" id="anomalyCount">1,284</div>
            <div style="font-size:0.7rem;">↑ +12% since midnight</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-tachometer-alt"></i></div>
            <div class="stat-title">SYSTEM CORRUPTION</div>
            <div class="stat-value" id="corruptionValue">68%</div>
            <div style="font-size:0.7rem;">containment failing</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-dragon"></i></div>
            <div class="stat-title">ACTIVE NIGHTMARES</div>
            <div class="stat-value" id="nightmareActive">3</div>
            <div style="font-size:0.7rem;">entities detected</div>
        </div>
    </div>

    <!-- main panels: performance & recent creepy activity -->
    <div class="main-panels">
        <!-- left panel - resources & stats with animated progress -->
        <div class="panel">
            <h3><i class="fas fa-chart-line"></i> DARK METRICS</h3>
            <div class="metric">
                <div class="metric-label"><span>⚡ Shadow Bandwidth</span><span id="bandwidthPercent">73%</span></div>
                <div class="progress-bar-bg"><div class="progress-fill" id="bandwidthFill" style="width: 73%;"></div></div>
            </div>
            <div class="metric">
                <div class="metric-label"><span>🧠 Neural Decay</span><span id="decayPercent">58%</span></div>
                <div class="progress-bar-bg"><div class="progress-fill" id="decayFill" style="width: 58%;"></div></div>
            </div>
            <div class="metric">
                <div class="metric-label"><span>🩸 Hemorrhage Rate</span><span id="hemorrhagePercent">92%</span></div>
                <div class="progress-bar-bg"><div class="progress-fill" id="hemorrhageFill" style="width: 92%;"></div></div>
            </div>
            <div class="chart-bars" id="barChartContainer">
                <!-- dynamic bar chart injected via js but we build with placeholders -->
            </div>
            <div class="flicker-text" style="font-size: 0.7rem; margin-top: 8px;"><i class="fas fa-skull-crossbones"></i> predictive corruption rising ...</div>
        </div>

        <!-- right panel: recent activity log + spooky timestamps -->
        <div class="panel">
            <h3><i class="fas fa-list-ul"></i> HAUNTED ACTIVITY LOG</h3>
            <ul class="activity-list" id="activityLog">
                <li><i class="fas fa-demon"></i><span>Possession attempt on node_03</span><span class="time-tag">just now</span></li>
                <li><i class="fas fa-skull"></i><span>Signal lost in sector 7</span><span class="time-tag">2 min ago</span></li>
                <li><i class="fas fa-ghost"></i><span>Entity whisper detected</span><span class="time-tag">7 min ago</span></li>
                <li><i class="fas fa-eye"></i><span>Unauthorized access from void</span><span class="time-tag">14 min ago</span></li>
                <li><i class="fas fa-fire"></i><span>Data corruption spreading</span><span class="time-tag">31 min ago</span></li>
            </ul>
            <div style="margin-top: 1rem; text-align: right;">
                <i class="fas fa-redo-alt" style="color:#dc4c6e; font-size:0.8rem; animation: spinSlow 4s infinite linear;"></i>
                <span style="font-size:0.7rem;"> auto-updating anomalies</span>
            </div>
        </div>
    </div>

    <!-- extra mini widget: interactive horror alert -->
    <div class="panel" style="margin-bottom: 1rem; background: rgba(0,0,0,0.55);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap:wrap;">
            <div><i class="fas fa-biohazard" style="color:#e63966; font-size: 1.4rem;"></i> <strong>NIGHTMARE PROTOCOL</strong> — <span id="dynamicMessage" class="flicker-text">VEIL IS THINNING</span></div>
            <div><i class="fas fa-waveform"></i> <span id="corruptTimer">00:00:00</span></div>
        </div>
    </div>

    <div class="footer">
        <i class="fas fa-skull-crossbones"></i> DARK DASHBOARD v.666 | HORROR MONITORING | ENTER AT YOUR OWN RISK
    </div>
</div>

<script>
    // Function to update date/time with scary format
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second:'2-digit' };
        const formatted = now.toLocaleDateString('en-US', options);
        document.getElementById('dateTimeStr').innerHTML = `<i class="fas fa-moon"></i> ${formatted}  🕸️`;
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();

    // dynamic updating of numeric values (random but to simulate scary live data)
    let threatInterval, anomalyInterval, corruptionInterval, nightmareInterval, barInterval;
    
    function updateThreat() {
        let val = (Math.random() * 20 + 85).toFixed(1);
        if(parseFloat(val) > 99.9) val = 99.9;
        document.getElementById('threatValue').innerText = val;
        const threatElem = document.getElementById('threatValue');
        threatElem.style.animation = 'none';
        threatElem.offsetHeight;
        threatElem.style.animation = 'textFlicker 0.5s';
    }
    
    function updateAnomalies() {
        let base = 1284;
        let delta = Math.floor(Math.random() * 60) - 10;
        let newVal = base + delta;
        if(newVal < 1100) newVal = 1190;
        document.getElementById('anomalyCount').innerText = newVal.toLocaleString();
    }
    
    function updateCorruption() {
        let corr = Math.floor(Math.random() * 25) + 60;
        if(corr > 94) corr = 92;
        document.getElementById('corruptionValue').innerText = corr + '%';
        // also update dynamic message
        const messages = ["VEIL IS THINNING", "SOMETHING WATCHES", "BLOOD MOON RISING", "DO NOT TURN BACK", "ENTITY APPROACHING", "CORRUPTION SPREADS"];
        const randomMsg = messages[Math.floor(Math.random() * messages.length)];
        document.getElementById('dynamicMessage').innerHTML = randomMsg + " ⚡";
    }
    
    function updateNightmareActive() {
        let nightmares = Math.floor(Math.random() * 4) + 1;
        if(nightmares > 5) nightmares = 5;
        document.getElementById('nightmareActive').innerText = nightmares;
    }
    
    // update progress bars & percentages randomly but keeping horror consistency
    function updateMetrics() {
        let bw = Math.floor(Math.random() * 30) + 60; // 60-90
        let decay = Math.floor(Math.random() * 35) + 50; // 50-85
        let hem = Math.floor(Math.random() * 20) + 75; // 75-95
        document.getElementById('bandwidthPercent').innerText = bw + '%';
        document.getElementById('decayPercent').innerText = decay + '%';
        document.getElementById('hemorrhagePercent').innerText = hem + '%';
        document.getElementById('bandwidthFill').style.width = bw + '%';
        document.getElementById('decayFill').style.width = decay + '%';
        document.getElementById('hemorrhageFill').style.width = hem + '%';
        // re-trigger progress transition effect
        let fills = document.querySelectorAll('.progress-fill');
        fills.forEach(fill => {
            fill.style.transition = 'width 0.8s cubic-bezier(0.2, 1.2, 0.4, 1)';
        });
    }
    
    // generate bar chart (spooky names) + animated heights
    function buildBarChart() {
        const container = document.getElementById('barChartContainer');
        container.innerHTML = '';
        const categories = ['WEEP', 'VOID', 'SHADOW', 'GHAST'];
        const values = [45, 72, 88, 54];
        for(let i=0; i<categories.length; i++) {
            const barDiv = document.createElement('div');
            barDiv.className = 'bar-item';
            const barFill = document.createElement('div');
            barFill.className = 'bar';
            const targetHeight = values[i] * 1.5; // max 135px (88*1.5=132)
            barFill.style.setProperty('--target', targetHeight + 'px');
            barFill.style.height = targetHeight + 'px';
            const labelSpan = document.createElement('div');
            labelSpan.className = 'bar-label';
            labelSpan.innerText = `${categories[i]} ${values[i]}%`;
            barDiv.appendChild(barFill);
            barDiv.appendChild(labelSpan);
            container.appendChild(barDiv);
        }
    }
    
    // update bars occasionally with new creepy numbers
    function updateBarChartRandom() {
        const bars = document.querySelectorAll('.bar');
        const labels = document.querySelectorAll('.bar-label');
        if(bars.length === 0) return;
        const newVals = [Math.floor(Math.random() * 50) + 30, Math.floor(Math.random() * 55) + 35, Math.floor(Math.random() * 45) + 45, Math.floor(Math.random() * 65) + 25];
        for(let i=0; i<bars.length; i++) {
            let targetH = newVals[i] * 1.5;
            bars[i].style.height = targetH + 'px';
            if(labels[i]) {
                let cat = labels[i].innerText.split(' ')[0];
                labels[i].innerText = `${cat} ${newVals[i]}%`;
            }
        }
    }
    
    // add a new activity log entry (scary rotating)
    let activityCounter = 0;
    const scaryEvents = [
        { icon: "fas fa-banshee", text: "Whispering from basement", time: "now" },
        { icon: "fas fa-hand-peace", text: "Cold touch detected", time: "just now" },
        { icon: "fas fa-skull", text: "Spectral reading spiked", time: "few sec ago" },
        { icon: "fas fa-ghost", text: "Poltergeist movement", time: "1 min ago" },
        { icon: "fas fa-eye", text: "Unblinking eye anomaly", time: "recent" },
        { icon: "fas fa-dragon", text: "Nightmare breach attempt", time: "30s ago" }
    ];
    function addActivity() {
        const activityList = document.getElementById('activityLog');
        const randomEvent = scaryEvents[Math.floor(Math.random() * scaryEvents.length)];
        const newItem = document.createElement('li');
        newItem.innerHTML = `<i class="${randomEvent.icon}"></i><span>${randomEvent.text}</span><span class="time-tag">${randomEvent.time}</span>`;
        activityList.prepend(newItem);
        if(activityList.children.length > 8) {
            activityList.removeChild(activityList.lastChild);
        }
        // subtle animation
        newItem.style.animation = 'fadeSlideDown 0.4s';
    }
    
    // corrupt timer running (stopwatch style increasing seconds)
    let secondsElapsed = 0;
    function updateCorruptTimer() {
        secondsElapsed++;
        let hrs = Math.floor(secondsElapsed / 3600);
        let mins = Math.floor((secondsElapsed % 3600) / 60);
        let secs = secondsElapsed % 60;
        document.getElementById('corruptTimer').innerHTML = `${hrs.toString().padStart(2,'0')}:${mins.toString().padStart(2,'0')}:${secs.toString().padStart(2,'0')}`;
    }
    
    // start all intervals to create live horror dashboard vibe
    function startLiveUpdates() {
        updateThreat();
        updateAnomalies();
        updateCorruption();
        updateNightmareActive();
        updateMetrics();
        buildBarChart();
        
        setInterval(() => {
            updateThreat();
        }, 4300);
        setInterval(() => {
            updateAnomalies();
        }, 5100);
        setInterval(() => {
            updateCorruption();
        }, 7000);
        setInterval(() => {
            updateNightmareActive();
        }, 9000);
        setInterval(() => {
            updateMetrics();
        }, 8000);
        setInterval(() => {
            updateBarChartRandom();
        }, 11000);
        setInterval(() => {
            addActivity();
        }, 12000);
        setInterval(() => {
            updateCorruptTimer();
        }, 1000);
        // extra text flicker random effect
        setInterval(() => {
            const msgDiv = document.getElementById('dynamicMessage');
            if(msgDiv) {
                msgDiv.style.opacity = '0.95';
                setTimeout(() => { if(msgDiv) msgDiv.style.opacity = '1'; }, 80);
            }
        }, 2000);
    }
    
    startLiveUpdates();
    
    // also small additional loading effect: initial progress bars widths animated on load
    window.addEventListener('load', () => {
        const fills = document.querySelectorAll('.progress-fill');
        fills.forEach(fill => {
            const w = fill.style.width;
            fill.style.width = '0%';
            setTimeout(() => {
                fill.style.width = w;
            }, 100);
        });
        // additional blood flicker animation on value
        setInterval(() => {
            const threatBox = document.getElementById('threatValue');
            if(threatBox) threatBox.classList.add('flicker-text');
            setTimeout(() => threatBox.classList.remove('flicker-text'), 500);
        }, 5000);
    });
</script>
</body>
</html>