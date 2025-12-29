// Untuk Spin Wheel
if (document.getElementById('spin-btn')) {
    const spinBtn = document.getElementById('spin-btn');
    const wheel = document.getElementById('wheel');
    const resultDiv = document.getElementById('result');
    
    spinBtn.addEventListener('click', () => {
        // Putar roda
        const spins = Math.floor(Math.random() * 360) + 1440; // Minimum 4 putaran
        wheel.style.transform = `rotate(${spins}deg)`;
        
        // Pilih perkataan rawak dari database
        setTimeout(() => {
            const randomIndex = Math.floor(Math.random() * words.length);
            const selectedWord = words[randomIndex];
            resultDiv.innerHTML = `
                <h3>Anda dapat:</h3>
                <p style="color:#667eea; font-size:28px;">${selectedWord.word}</p>
                <small>Kategori: ${selectedWord.category}</small>
            `;
        }, 3000);
    });
}

// Untuk Drag and Drop Bina Ayat
let draggedWord = null;

// Fungsi untuk drag start
document.addEventListener('dragstart', function(e) {
    if (e.target.classList.contains('word-item')) {
        draggedWord = e.target.dataset.word;
        e.target.style.opacity = '0.5';
    }
});

// Fungsi untuk drag end
document.addEventListener('dragend', function(e) {
    if (e.target.classList.contains('word-item')) {
        e.target.style.opacity = '1';
    }
});

// Fungsi untuk drop word
function dropWord(e) {
    e.preventDefault();
    if (draggedWord) {
        const sentenceContainer = document.getElementById('sentence-container');
        const wordElement = document.createElement('span');
        wordElement.className = 'sentence-word';
        wordElement.textContent = draggedWord;
        wordElement.draggable = true;
        
        // Allow reordering within sentence
        wordElement.addEventListener('dragstart', function(ev) {
            ev.dataTransfer.setData('text/plain', this.textContent);
            this.style.opacity = '0.5';
        });
        
        wordElement.addEventListener('dragend', function() {
            this.style.opacity = '1';
        });
        
        sentenceContainer.appendChild(wordElement);
        draggedWord = null;
    }
}

// Allow reordering in sentence container
document.getElementById('sentence-container')?.addEventListener('dragover', function(e) {
    e.preventDefault();
});

document.getElementById('sentence-container')?.addEventListener('drop', function(e) {
    e.preventDefault();
    const word = e.dataTransfer.getData('text/plain');
    if (word) {
        const wordElement = document.createElement('span');
        wordElement.className = 'sentence-word';
        wordElement.textContent = word;
        wordElement.draggable = true;
        
        wordElement.addEventListener('dragstart', function(ev) {
            ev.dataTransfer.setData('text/plain', this.textContent);
            this.style.opacity = '0.5';
        });
        
        wordElement.addEventListener('dragend', function() {
            this.style.opacity = '1';
        });
        
        // Add at drop position or at end
        if (e.target.className === 'sentence-container') {
            this.appendChild(wordElement);
        } else if (e.target.className === 'sentence-word') {
            this.insertBefore(wordElement, e.target);
        }
    }
});

// Fungsi untuk simpan ayat
function saveSentence() {
    const sentenceContainer = document.getElementById('sentence-container');
    const words = Array.from(sentenceContainer.querySelectorAll('.sentence-word'));
    const sentence = words.map(word => word.textContent).join(' ');
    
    // Simpan ke session (boleh ubah untuk simpan ke database nanti)
    fetch('save_sentence.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'sentence=' + encodeURIComponent(sentence)
    })
    .then(response => response.text())
    .then(data => {
        alert('Ayat disimpan: ' + sentence);
        // Redirect ke halaman utama
        window.location.href = 'index.php';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ayat disimpan secara local: ' + sentence);
        // Simpan ke localStorage sebagai backup
        localStorage.setItem('current_sentence', sentence);
        window.location.href = 'index.php';
    });
}

// Fungsi untuk kosongkan ayat
function clearSentence() {
    const sentenceContainer = document.getElementById('sentence-container');
    sentenceContainer.innerHTML = '';
}

// Load sentence from localStorage on page load
window.addEventListener('load', function() {
    const savedSentence = localStorage.getItem('current_sentence');
    if (savedSentence) {
        // You can load it back if needed
    }
});