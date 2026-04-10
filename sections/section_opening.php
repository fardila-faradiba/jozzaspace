<!-- OPENING PAGE SECTION -->
<style>
    /* ==== OPENING PAGE OVERLAY ==== */
    #opening-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: linear-gradient(135deg, #F4C7D3 0%, #C8D5C8 100%);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    #opening-overlay.hidden {
        display: none;
    }

    /* Opening Content Container */
    .opening-content {
        text-align: center;
        position: relative;
        z-index: 10001;
        max-width: 800px;
        padding: 2rem;
    }

    .opening-logo {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 5rem;
        font-weight: 900;
        color: white;
        text-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        margin-bottom: 1rem;
    }

    .opening-tagline {
        font-family: 'Inter', Arial, sans-serif;
        font-size: 1.3rem;
        color: rgba(255, 255, 255, 0.95);
        font-weight: 300;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 2rem;
    }

    .opening-divider {
        width: 150px;
        height: 2px;
        background: white;
        margin: 1.5rem auto;
    }

    .opening-subtitle {
        font-family: 'Caveat', cursive;
        font-size: 2rem;
        color: white;
        margin: 1.5rem 0 2.5rem;
    }

    /* Buttons */
    .opening-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
    }

    .enter-button {
        background: white;
        color: #4A5D49;
        padding: 15px 45px;
        border-radius: 50px;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
    }

    .enter-button:hover {
        background: #F4C7D3;
        color: white;
        transform: translateY(-3px);
    }

    .skip-button {
        background: transparent;
        color: white;
        padding: 13px 35px;
        border-radius: 50px;
        font-family: 'Inter', Arial, sans-serif;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        border: 2px solid white;
        transition: all 0.3s ease;
    }

    .skip-button:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* Scroll Hint */
    .scroll-hint {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        color: white;
    }

    .scroll-hint-text {
        font-family: 'Inter', Arial, sans-serif;
        font-size: 0.8rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
        opacity: 0.8;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .opening-logo {
            font-size: 3rem;
        }

        .opening-tagline {
            font-size: 1rem;
        }

        .opening-subtitle {
            font-size: 1.5rem;
        }

        .opening-buttons {
            flex-direction: column;
        }

        .enter-button,
        .skip-button {
            width: 200px;
        }
    }
</style>

<!-- OPENING PAGE HTML -->
<div id="opening-overlay">
    <div class="opening-content">
        <h1 class="opening-logo">JOZA SPACE</h1>
        <p class="opening-tagline">Premium Cafe Experience</p>
        <div class="opening-divider"></div>
        <p class="opening-subtitle">Where Coffee Meets Comfort</p>
        
        <div class="opening-buttons">
            <button class="enter-button" onclick="closeOpening()">Enter Site</button>
            <button class="skip-button" onclick="closeOpening()">Skip</button>
        </div>
    </div>

    <div class="scroll-hint">
        <p class="scroll-hint-text">Or scroll to continue</p>
    </div>
</div>

<script>
    function closeOpening() {
        document.getElementById('opening-overlay').classList.add('hidden');
    }

    // Scroll to close
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            closeOpening();
        }
    });
</script>