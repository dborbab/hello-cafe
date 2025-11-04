<?php

    echo $this->layout("_theme");
?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #2d3748;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            color: #718096;
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .feedback-form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .form-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .rating-container {
            display: grid;
            gap: 25px;
        }

        .rating-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            transition: all 0.3s;
        }

        .rating-item:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
        }

        .rating-label {
            font-weight: 600;
            color: #2d3748;
            flex: 1;
        }

        .stars {
            display: flex;
            gap: 8px;
        }

        .star {
            font-size: 24px;
            color: #e2e8f0;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }

        .star:hover,
        .star.active {
            color: #fbbf24;
            transform: scale(1.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .form-input,
        .form-textarea,
        .form-select {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
            font-family: inherit;
        }

        .form-input:focus,
        .form-textarea:focus,
        .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .checkbox-item:hover {
            background: #f1f5f9;
        }

        .checkbox-item input {
            width: 18px;
            height: 18px;
            accent-color: #667eea;
        }

        .checkbox-item label {
            cursor: pointer;
            font-weight: 500;
        }

        .emoji-rating {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .emoji-option {
            text-align: center;
            cursor: pointer;
            padding: 15px;
            border-radius: 15px;
            transition: all 0.3s;
            background: #f8fafc;
            min-width: 80px;
        }

        .emoji-option:hover {
            background: #f1f5f9;
            transform: translateY(-3px);
        }

        .emoji-option.selected {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: scale(1.05);
        }

        .emoji {
            font-size: 32px;
            margin-bottom: 8px;
            display: block;
        }

        .emoji-label {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .photo-upload {
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            background: #f8fafc;
            transition: all 0.3s;
            cursor: pointer;
        }

        .photo-upload:hover {
            border-color: #667eea;
            background: #f1f5f9;
        }

        .photo-upload.dragover {
            border-color: #667eea;
            background: #e6fffa;
        }

        .upload-icon {
            font-size: 48px;
            color: #cbd5e0;
            margin-bottom: 15px;
        }

        .upload-text {
            color: #718096;
            font-weight: 500;
        }

        .photo-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .preview-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 1;
        }

        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .remove-photo {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .submit-section {
            text-align: center;
            padding-top: 20px;
            border-top: 2px solid #f1f5f9;
        }

        .submit-btn {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.2);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(72, 187, 120, 0.3);
        }

        .submit-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .success-message {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .success-icon {
            font-size: 4rem;
            color: #48bb78;
            margin-bottom: 20px;
        }

        .success-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .success-subtitle {
            color: #718096;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .back-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .character-count {
            text-align: right;
            font-size: 0.8rem;
            color: #718096;
            margin-top: 5px;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feedback-form,
        .success-message {
            animation: slideIn 0.6s ease-out;
        }

        @media (max-width: 768px) {
            .rating-item {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .emoji-rating {
                flex-wrap: wrap;
            }
            
            .checkbox-group {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Seu Feedback</h1>
            <p class="subtitle">Sua opinião é fundamental para continuarmos oferecendo<br>a melhor experiência no Hello Café</p>
        </div>

        <form class="feedback-form" id="feedbackForm">
            <!-- Avaliação Geral -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">⭐</div>
                    Avaliação Geral
                </div>
                <div class="emoji-rating">
                    <div class="emoji-option" data-value="1" onclick="selectEmoji(1)">
                        <span class="emoji">😞</span>
                        <div class="emoji-label">Ruim</div>
                    </div>
                    <div class="emoji-option" data-value="2" onclick="selectEmoji(2)">
                        <span class="emoji">😐</span>
                        <div class="emoji-label">Regular</div>
                    </div>
                    <div class="emoji-option" data-value="3" onclick="selectEmoji(3)">
                        <span class="emoji">😊</span>
                        <div class="emoji-label">Bom</div>
                    </div>
                    <div class="emoji-option" data-value="4" onclick="selectEmoji(4)">
                        <span class="emoji">😄</span>
                        <div class="emoji-label">Muito Bom</div>
                    </div>
                    <div class="emoji-option" data-value="5" onclick="selectEmoji(5)">
                        <span class="emoji">🤩</span>
                        <div class="emoji-label">Excelente</div>
                    </div>
                </div>
                <input type="hidden" id="overallRating" name="overallRating" required>
            </div>

            <!-- Avaliações Específicas -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">📊</div>
                    Avalie Nossos Serviços
                </div>
                <div class="rating-container">
                    <div class="rating-item">
                        <span class="rating-label">Qualidade dos Cafés</span>
                        <div class="stars" data-rating="quality">
                            <span class="star" data-value="1">⭐</span>
                            <span class="star" data-value="2">⭐</span>
                            <span class="star" data-value="3">⭐</span>
                            <span class="star" data-value="4">⭐</span>
                            <span class="star" data-value="5">⭐</span>
                        </div>
                    </div>
                    <div class="rating-item">
                        <span class="rating-label">Atendimento</span>
                        <div class="stars" data-rating="service">
                            <span class="star" data-value="1">⭐</span>
                            <span class="star" data-value="2">⭐</span>
                            <span class="star" data-value="3">⭐</span>
                            <span class="star" data-value="4">⭐</span>
                            <span class="star" data-value="5">⭐</span>
                        </div>
                    </div>
                    <div class="rating-item">
                        <span class="rating-label">Ambiente</span>
                        <div class="stars" data-rating="environment">
                            <span class="star" data-value="1">⭐</span>
                            <span class="star" data-value="2">⭐</span>
                            <span class="star" data-value="3">⭐</span>
                            <span class="star" data-value="4">⭐</span>
                            <span class="star" data-value="5">⭐</span>
                        </div>
                    </div>
                    <div class="rating-item">
                        <span class="rating-label">Velocidade do Atendimento</span>
                        <div class="stars" data-rating="speed">
                            <span class="star" data-value="1">⭐</span>
                            <span class="star" data-value="2">⭐</span>
                            <span class="star" data-value="3">⭐</span>
                            <span class="star" data-value="4">⭐</span>
                            <span class="star" data-value="5">⭐</span>
                        </div>
                    </div>
                    <div class="rating-item">
                        <span class="rating-label">Custo-Benefício</span>
                        <div class="stars" data-rating="value">
                            <span class="star" data-value="1">⭐</span>
                            <span class="star" data-value="2">⭐</span>
                            <span class="star" data-value="3">⭐</span>
                            <span class="star" data-value="4">⭐</span>
                            <span class="star" data-value="5">⭐</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações do Cliente -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">👤</div>
                    Suas Informações
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label" for="customerName">Nome Completo</label>
                        <input type="text" id="customerName" name="customerName" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="customerEmail">E-mail</label>
                        <input type="email" id="customerEmail" name="customerEmail" class="form-input" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="visitFrequency">Com que frequência você nos visita?</label>
                    <select id="visitFrequency" name="visitFrequency" class="form-select" required>
                        <option value="">Selecione uma opção</option>
                        <option value="daily">Diariamente</option>
                        <option value="weekly">Semanalmente</option>
                        <option value="monthly">Mensalmente</option>
                        <option value="rarely">Raramente</option>
                        <option value="first-time">Primeira vez</option>
                    </select>
                </div>
            </div>

            <!-- Comentários -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">💭</div>
                    Seus Comentários
                </div>
                <div class="form-group">
                    <label class="form-label" for="comments">O que você mais gostou na sua experiência?</label>
                    <textarea id="comments" name="comments" class="form-textarea" placeholder="Conte-nos sobre o que mais chamou sua atenção..." maxlength="500"></textarea>
                    <div class="character-count" id="commentsCount">0/500 caracteres</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="suggestions">Sugestões de melhoria</label>
                    <textarea id="suggestions" name="suggestions" class="form-textarea" placeholder="Como podemos melhorar ainda mais sua experiência?" maxlength="500"></textarea>
                    <div class="character-count" id="suggestionsCount">0/500 caracteres</div>
                </div>
            </div>

            <!-- Preferências -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">❤️</div>
                    Suas Preferências
                </div>
                <div class="form-group">
                    <label class="form-label">Quais são seus produtos favoritos? (Marque todos que se aplicam)</label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="espresso" name="favorites" value="espresso">
                            <label for="espresso">Espresso</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="cappuccino" name="favorites" value="cappuccino">
                            <label for="cappuccino">Cappuccino</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="latte" name="favorites" value="latte">
                            <label for="latte">Latte</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="americano" name="favorites" value="americano">
                            <label for="americano">Americano</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="mocha" name="favorites" value="mocha">
                            <label for="mocha">Mocha</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="frappe" name="favorites" value="frappe">
                            <label for="frappe">Frappé</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload de Fotos -->
            <div class="form-section">
                <div class="section-title">
                    <div class="section-icon">📸</div>
                    Compartilhe sua Experiência
                </div>
                <div class="form-group">
                    <label class="form-label">Tem fotos da sua visita? Compartilhe conosco! (Opcional)</label>
                    <div class="photo-upload" id="photoUpload" onclick="document.getElementById('photoInput').click()">
                        <div class="upload-icon">📸</div>
                        <div class="upload-text">
                            Clique aqui ou arraste suas fotos<br>
                            <small>Formatos aceitos: JPG, PNG, GIF (máx. 5MB cada)</small>
                        </div>
                    </div>
                    <input type="file" id="photoInput" multiple accept="image/*" style="display: none;">
                    <div class="photo-preview" id="photoPreview"></div>
                </div>
            </div>

            <div class="submit-section">
                <button type="submit" class="submit-btn" id="submitBtn">
                    Enviar Feedback
                </button>
            </div>
        </form>

        <div class="success-message" id="successMessage">
            <div class="success-icon">🎉</div>
            <div class="success-title">Obrigado pelo seu feedback!</div>
            <div class="success-subtitle">
                Sua opinião é muito importante para nós. Utilizaremos suas sugestões para continuar melhorando a experiência no Hello Café.
            </div>
            <a href="#" class="back-btn" onclick="resetForm()">Enviar Outro Feedback</a>
        </div>
    </div>

    <script>
        let ratings = {};
        let overallRating = 0;
        let uploadedPhotos = [];

        // Initialize star ratings
        document.querySelectorAll('.stars').forEach(starsContainer => {
            const category = starsContainer.getAttribute('data-rating');
            const stars = starsContainer.querySelectorAll('.star');
            
            stars.forEach((star, index) => {
                star.addEventListener('click', () => {
                    const value = index + 1;
                    ratings[category] = value;
                    
                    // Update visual state
                    stars.forEach((s, i) => {
                        s.classList.toggle('active', i < value);
                    });
                });
                
                star.addEventListener('mouseenter', () => {
                    stars.forEach((s, i) => {
                        s.style.color = i <= index ? '#fbbf24' : '#e2e8f0';
                    });
                });
                
                starsContainer.addEventListener('mouseleave', () => {
                    const currentRating = ratings[category] || 0;
                    stars.forEach((s, i) => {
                        s.style.color = i < currentRating ? '#fbbf24' : '#e2e8f0';
                    });
                });
            });
        });

        function selectEmoji(value) {
            overallRating = value;
            document.getElementById('overallRating').value = value;
            
            // Update visual state
            document.querySelectorAll('.emoji-option').forEach(option => {
                option.classList.remove('selected');
            });
            document.querySelector(`[data-value="${value}"]`).classList.add('selected');
        }

        // Character counters
        function setupCharacterCounter(textareaId, counterId) {
            const textarea = document.getElementById(textareaId);
            const counter = document.getElementById(counterId);
            
            textarea.addEventListener('input', () => {
                const current = textarea.value.length;
                const max = textarea.getAttribute('maxlength');
                counter.textContent = `${current}/${max} caracteres`;
                
                if (current > max * 0.9) {
                    counter.style.color = '#e53e3e';
                } else {
                    counter.style.color = '#718096';
                }
            });
        }

        setupCharacterCounter('comments', 'commentsCount');
        setupCharacterCounter('suggestions', 'suggestionsCount');

        // Photo upload functionality
        const photoUpload = document.getElementById('photoUpload');
        const photoInput = document.getElementById('photoInput');
        const photoPreview = document.getElementById('photoPreview');

        photoInput.addEventListener('change', handlePhotoSelection);

        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            photoUpload.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            photoUpload.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            photoUpload.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            photoUpload.classList.add('dragover');
        }

        function unhighlight() {
            photoUpload.classList.remove('dragover');
        }

        photoUpload.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            handleFiles(files);
        });

        function handlePhotoSelection(e) {
            handleFiles(e.target.files);
        }

        function handleFiles(files) {
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/') && file.size <= 5 * 1024 * 1024) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        uploadedPhotos.push({
                            file: file,
                            dataUrl: e.target.result
                        });
                        updatePhotoPreview();
                    };
                    reader.readAsDataURL(file);
                } else {
                    alert('Por favor, selecione apenas imagens de até 5MB.');
                }
            });
        }

        function updatePhotoPreview() {
            photoPreview.innerHTML = uploadedPhotos.map((photo, index) => `
                <div class="preview-item">
                    <img src="${photo.dataUrl}" alt="Preview" class="preview-image">
                    <button type="button" class="remove-photo" onclick="removePhoto(${index})">×</button>
                </div>
            `).join('');
        }

        function removePhoto(index) {
            uploadedPhotos.splice(index, 1);
            updatePhotoPreview();
        }

        // Form submission
        document.getElementById('feedbackForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const formData = new FormData(e.target);
            
            // Validate required ratings
            if (!overallRating) {
                alert('Por favor, selecione uma avaliação geral.');
                return;
            }
            
            // Add ratings to form data
            formData.append('overallRating', overallRating);
            Object.entries(ratings).forEach(([key, value]) => {
                formData.append(`rating_${key}`, value);
            });
            
            // Add photos
            uploadedPhotos.forEach((photo, index) => {
                formData.append(`photo_${index}`, photo.file);
            });
            
            // Simulate form submission
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';
            
            try {
                // Simulate API call
                await new Promise(resolve => setTimeout(resolve, 2000));
                
                // Show success message
                document.getElementById('feedbackForm').style.display = 'none';
                document.getElementById('successMessage').style.display = 'block';
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
            } catch (error) {
                alert('Erro ao enviar feedback. Tente novamente.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Enviar Feedback';
            }
        });

        function resetForm() {
            document.getElementById('feedbackForm').style.display = 'block';
            document.getElementById('successMessage').style.display = 'none';
            document.getElementById('feedbackForm').reset();
            
            // Reset all states
            ratings = {};
            overallRating = 0;
            uploadedPhotos = [];
            
            // Reset visual states
            document.querySelectorAll('.star').forEach(star => {
                star.classList.remove('active');
                star.style.color = '#e2e8f0';
            });
            
            document.querySelectorAll('.emoji-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            updatePhotoPreview();
            
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('submitBtn').textContent = 'Enviar
