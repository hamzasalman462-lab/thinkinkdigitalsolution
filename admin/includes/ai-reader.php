<?php
/**
 * AI Voice Reader Widget (Robust Version)
 * Location: includes/ai-reader.php
 */
?>

<style>
    /* AI Reader Floating Button */
    #ai-reader-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 14px 24px;
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        transition: all 0.3s ease;
        z-index: 9999;
    }

    #ai-reader-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.6);
    }

    #ai-reader-btn.playing {
        background: #ffffff;
        color: #4C1D95;
    }

    #ai-reader-btn.playing i {
        color: #8B5CF6;
        animation: pulse-reader 1.5s infinite;
    }

    #ai-reader-btn i {
        font-size: 18px;
    }

    @keyframes pulse-reader {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
</style>

<button id="ai-reader-btn" onclick="toggleAIReader()" style="display: none;">
    <i class="bi bi-play-circle-fill"></i>
    <span id="ai-reader-text">Listen with AI</span>
</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('ai-reader-btn');
    
    // 1. Check support
    if ('speechSynthesis' in window) {
        btn.style.display = 'flex';
    } else {
        console.warn('SpeechSynthesis not supported.');
        return;
    }

    let synth = window.speechSynthesis;
    let utterance = null;
    let isPlaying = false;
    let voicesLoaded = false;

    // 2. Preload voices
    function loadVoices() {
        if (synth.getVoices().length > 0) {
            voicesLoaded = true;
        }
    }
    if (synth.onvoiceschanged !== undefined) {
        synth.onvoiceschanged = loadVoices;
    }
    loadVoices();

    // 3. Smarter Text Extractor (Skips hidden elements)
    function getReadableText() {
        // We target specific text elements, but we MUST filter out hidden ones.
        const selectors = 'h1, h2, h3, h4, h5, h6, p, li, .mini-price, .service-plan-header, .comp-text, .comp-title';
        const elements = document.querySelectorAll(selectors);
        
        let textParts = [];
        
        elements.forEach(el => {
            // Skip if hidden via display:none, visibility:hidden, or opacity:0
            const style = window.getComputedStyle(el);
            if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') {
                return;
            }

            // Skip navigation, footer, buttons, and the AI button itself
            if (el.closest('nav') || el.closest('footer') || el.closest('button') || el.closest('#ai-reader-btn') || el.closest('.site-footer')) {
                return;
            }
            
            // Skip "View Plans" toggles to keep reading clean
            if (el.classList.contains('service-plan-toggle')) return;

            const text = el.innerText.trim();
            if (text.length > 0) {
                // Add a pause after headers and list items for natural reading
                if (el.tagName.match(/^H[1-6]$/) || el.tagName === 'LI') {
                    textParts.push(text + '. ');
                } else {
                    textParts.push(text);
                }
            }
        });

        // Clean up and join
        let finalText = textParts.join(' ').replace(/\s+/g, ' ').replace(/\.\./g, '.');
        return finalText;
    }

    // 4. Toggle Function
    window.toggleAIReader = function() {
        const btnText = document.getElementById('ai-reader-text');
        const btnIcon = btn.querySelector('i');

        if (isPlaying) {
            // STOP Reading
            synth.cancel();
            isPlaying = false;
            btn.classList.remove('playing');
            btnText.innerText = 'Listen with AI';
            btnIcon.className = 'bi bi-play-circle-fill';
            return;
        }

        // START Reading
        const text = getReadableText();
        if (!text || text.length < 10) {
            alert("Not enough text to read on this page.");
            return;
        }

        synth.cancel(); // Clear any pending speech

        utterance = new SpeechSynthesisUtterance(text);
        
        // Voice Selection
        const voices = synth.getVoices();
        if (voices.length > 0) {
            // Try to find a natural English voice
            const preferredVoice = voices.find(v => v.lang.includes('en') && v.name.includes('Google')) || 
                                   voices.find(v => v.lang.includes('en-US')) || 
                                   voices.find(v => v.lang.includes('en'));
            if (preferredVoice) {
                utterance.voice = preferredVoice;
            }
        }

        utterance.rate = 1.0; 
        utterance.pitch = 1.0; 
        utterance.volume = 1.0;

        // UI Updates
        isPlaying = true;
        btn.classList.add('playing');
        btnText.innerText = 'Stop Reading';
        btnIcon.className = 'bi bi-stop-circle-fill';

        // On finish
        utterance.onend = function() {
            isPlaying = false;
            btn.classList.remove('playing');
            btnText.innerText = 'Listen with AI';
            btnIcon.className = 'bi bi-play-circle-fill';
        };

        // On error
        utterance.onerror = function(e) {
            console.error('Speech Synthesis Error:', e);
            isPlaying = false;
            btn.classList.remove('playing');
            btnText.innerText = 'Listen with AI';
            btnIcon.className = 'bi bi-play-circle-fill';
        };

        synth.speak(utterance);
    };
});
</script>