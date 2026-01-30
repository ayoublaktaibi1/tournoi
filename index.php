<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الفرق - الدوري الرمضاني</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <img src="images/logo.jpg" alt="شعار الدوري" class="form-logo">
    <h1>استمارة التسجيل في الدوري</h1>
    
    <form action="traitement.php" method="POST" enctype="multipart/form-data" id="mainForm">
        
        <div class="section">
            <h3><i class="ri-flag-fill"></i> معلومات الفريق</h3>
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; align-items: start;">
                <div>
                    <label>اسم الفريق</label>
                    <input type="text" name="nom_equipe" required>
                </div>
                <div>
                    <label>شعار الفريق (Logo)</label>
                    <input type="file" name="logo_equipe" accept=".jpg,.jpeg,.png">
                </div>
            </div>
        </div>

        <div class="section">
            <h3><i class="ri-user-star-fill"></i> معلومات العميد</h3>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <div>
                    <label>الاسم الشخصي</label>
                    <input type="text" name="resp_prenom" required>
                </div>
                <div>
                    <label>الاسم العائلي</label>
                    <input type="text" name="resp_nom" required>
                </div>
            </div>
            
            <label>تاريخ الازدياد</label>
            <input type="date" name="resp_dob" id="resp_dob" required onchange="checkAge('resp')">
            <p id="resp_age_msg" class="alert"></p>

            <div id="resp_docs">
                <div id="resp_minor_doc" class="hidden">
                    <label class="doc-label-minor"><i class="ri-file-text-line"></i>التزام ولي الأمر:</label>
                    <input type="file" name="resp_parental" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                <div id="resp_adult_doc" class="hidden">
                    <label class="doc-label-adult"><i class="ri-file-text-line"></i>البطاقة الوطنية (CIN):</label>
                    <input type="file" name="resp_cin" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                
                <label><i class="ri-file-text-line"></i> التزام العميد:</label>
                <input type="file" name="resp_engagement" required accept=".jpg,.jpeg,.png,.pdf">
            </div>
        </div>

        <div class="section">
            <h3><i class="ri-team-fill"></i> لائحة اللاعبين</h3>
            
            <div id="players_visual_list"></div>
            
            <br>
            <button type="button" class="btn btn-add" onclick="openModal()">
                <i class="ri-add-circle-line"></i> إضافة لاعب
            </button>
            
            <div id="hidden_players_inputs" class="hidden"></div>
        </div>

        <button type="submit" class="btn">تأكيد التسجيل النهائي </button>
    </form>
</div>

<div class="modal-overlay" id="playerModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>إضافة / تعديل لاعب</h3>
            <button type="button" class="btn-close-modal" onclick="closeModal()">
                <i class="ri-close-line"></i>
            </button>
        </div>
        
        <div id="modal_body_inputs">
            </div>

        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModal()">إلغاء</button>
            <button type="button" class="btn-save" onclick="savePlayerFromModal()">حفظ اللاعب</button>
        </div>
    </div>
</div>

<script>
    const REQUIRED_PLAYERS = 10;
    let playerCount = 0;
    let currentPlayerId = null; 

    // Configuration par défaut pour SweetAlert (couleur verte)
    const swalConfig = {
        confirmButtonColor: '#00674F',
        confirmButtonText: 'حسناً'
    };

    // Vérification avant l'envoi du formulaire
    document.getElementById('mainForm').addEventListener('submit', function(e) {
        const currentCount = document.getElementById('players_visual_list').childElementCount;
        
        if (currentCount !== REQUIRED_PLAYERS) {
            e.preventDefault(); // Bloquer l'envoi
            
            // ❌ Pop-up Erreur (Nombre incorrect)
            Swal.fire({
                icon: 'error',
                title: 'تنبيه هام',
                text: `يجب إضافة ${REQUIRED_PLAYERS} لاعبين بالضبط لإتمام التسجيل.`,
                footer: `(عدد اللاعبين الحاليين: ${currentCount})`,
                confirmButtonColor: '#d33', // Rouge pour l'erreur
                confirmButtonText: 'فهمت'
            });
        }
    });

    function openModal() {
        const currentCount = document.getElementById('players_visual_list').childElementCount;
        
        // Bloquer si on a déjà 10 joueurs
        if (currentCount >= REQUIRED_PLAYERS) {
            // 🛑 Pop-up Warning (Limite atteinte)
            Swal.fire({
                icon: 'warning',
                title: 'اكتمل العدد',
                text: 'لقد وصلت إلى العدد المطلوب (10 لاعبين). لا يمكن إضافة المزيد.',
                confirmButtonColor: '#00674F',
                confirmButtonText: 'موافق'
            });
            return;
        }

        const modal = document.getElementById('playerModal');
        const modalBody = document.getElementById('modal_body_inputs');
        
        currentPlayerId = 'player_' + Date.now();
        modalBody.innerHTML = generatePlayerFieldsHTML(currentPlayerId, playerCount);
        
        requestAnimationFrame(() => modal.classList.add('active'));
    }

    function closeModal(isSaving = false) {
        const modal = document.getElementById('playerModal');
        const modalBody = document.getElementById('modal_body_inputs');
        const hiddenZone = document.getElementById('hidden_players_inputs');

        modal.classList.remove('active');

        setTimeout(() => {
            if (currentPlayerId) {
                const container = document.getElementById(`container_${currentPlayerId}`);
                const isExistingPlayer = document.getElementById(`card_${currentPlayerId}`);

                if (container) {
                    if (isSaving || isExistingPlayer) {
                        hiddenZone.appendChild(container);
                    }
                }
            }
            modalBody.innerHTML = ''; 
            currentPlayerId = null;
        }, 300);
    }

    function savePlayerFromModal() {
        const container = document.getElementById(`container_${currentPlayerId}`);
        const prenom = document.getElementById(`prenom_${currentPlayerId}`).value;
        const nom = document.getElementById(`nom_${currentPlayerId}`).value;
        const dob = document.getElementById(`dob_${currentPlayerId}`).value;

        // Validation des champs vides
        if(!prenom || !nom || !dob) { 
            // ⚠️ Pop-up Info (Champs vides)
            Swal.fire({
                icon: 'info',
                title: 'بيانات ناقصة',
                text: 'المرجو ملء جميع المعلومات (الاسم وتاريخ الازدياد).',
                confirmButtonColor: '#00674F',
                confirmButtonText: 'موافق'
            });
            return; 
        }

        createVisualCard(currentPlayerId, prenom, nom);

        if (!container.hasAttribute('data-edited')) {
            playerCount++;
            container.setAttribute('data-edited', 'true');
        }
        
        updateUIState();
        closeModal(true);

        // ✅ Petit Pop-up succès (Toast) en haut à gauche
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end', // En arabe (RTL), "end" s'affiche à gauche, parfait.
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });

        Toast.fire({
            icon: 'success',
            title: 'تم حفظ اللاعب بنجاح'
        });
    }

    function generatePlayerFieldsHTML(id, index) {
        return `
            <div id="container_${id}" data-index="${index}">
                <label>الاسم الشخصي</label>
                <input type="text" name="players[${index}][prenom]" id="prenom_${id}" required>
                
                <label>الاسم العائلي</label>
                <input type="text" name="players[${index}][nom]" id="nom_${id}" required>
                
                <label>تاريخ الازدياد</label>
                <input type="date" name="players[${index}][dob]" id="dob_${id}" required onchange="checkPlayerAge('${id}', '${index}')">
                <p id="msg_${id}" class="alert"></p>

                <div id="minor_doc_${id}" class="hidden">
                    <label class="doc-label-minor"><i class="ri-file-text-line"></i>التزام ولي الأمر:</label>
                    <input type="file" name="players_files[${index}][parental]" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                <div id="adult_doc_${id}" class="hidden">
                    <label class="doc-label-adult"><i class="ri-file-text-line"></i>البطاقة الوطنية (CIN):</label>
                    <input type="file" name="players_files[${index}][cin]" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>
        `;
    }

    function createVisualCard(id, prenom, nom) {
        const list = document.getElementById('players_visual_list');
        const existingCard = document.getElementById(`card_${id}`);
        if(existingCard) existingCard.remove();

        const html = `
            <div class="player-card-display" id="card_${id}">
                <div class="player-info">
                    <strong>${prenom} ${nom}</strong>
                    <span><i class="ri-check-line"></i> تم الحفظ</span>
                </div>
                <button type="button" class="btn-edit" onclick="editPlayer('${id}')" title="تعديل">
                    <i class="ri-pencil-line"></i>
                </button>
            </div>
        `;
        list.insertAdjacentHTML('beforeend', html);
    }

    function editPlayer(id) {
        const modal = document.getElementById('playerModal');
        const modalBody = document.getElementById('modal_body_inputs');
        const hiddenContainer = document.getElementById(`container_${id}`);

        if (!hiddenContainer) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'تعذر العثور على بيانات اللاعب.',
                confirmButtonColor: '#d33'
            });
            return;
        }

        modalBody.appendChild(hiddenContainer);
        currentPlayerId = id;
        requestAnimationFrame(() => modal.classList.add('active'));
    }

    function updateUIState() {
        const currentCount = document.getElementById('players_visual_list').childElementCount;
        const addBtn = document.querySelector('.btn-add');
        if (currentCount >= REQUIRED_PLAYERS) {
            addBtn.style.display = 'none';
        } else {
            addBtn.style.display = 'flex';
        }
    }

    function calculateAge(dateString) {
        const today = new Date();
        const birthDate = new Date(dateString);
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
        return age;
    }

    function checkAge(type) {
        const dobInput = document.getElementById('resp_dob');
        const age = calculateAge(dobInput.value);
        const minorDiv = document.getElementById('resp_minor_doc');
        const adultDiv = document.getElementById('resp_adult_doc');
        const msgDiv = document.getElementById('resp_age_msg');
        
        if (age < 18) {
            msgDiv.innerHTML = '<i class="ri-alert-fill"></i> أقل من 18 سنة';
            minorDiv.classList.remove('hidden'); adultDiv.classList.add('hidden');
            minorDiv.querySelector('input').required = true; adultDiv.querySelector('input').required = false;
        } else {
            msgDiv.innerHTML = "";
            minorDiv.classList.add('hidden'); adultDiv.classList.remove('hidden');
            minorDiv.querySelector('input').required = false; adultDiv.querySelector('input').required = true;
        }
    }

    function checkPlayerAge(id, index) {
        const dobInput = document.getElementById(`dob_${id}`);
        const age = calculateAge(dobInput.value);
        const minorDiv = document.getElementById(`minor_doc_${id}`);
        const adultDiv = document.getElementById(`adult_doc_${id}`);
        const msg = document.getElementById(`msg_${id}`);

        if (age < 18) {
            msg.innerHTML = '<i class="ri-alert-fill"></i> يجب تحميل التزام ولي الأمر';
            minorDiv.classList.remove('hidden'); adultDiv.classList.add('hidden');
            minorDiv.querySelector('input').required = true; adultDiv.querySelector('input').required = false;
        } else {
            msg.innerHTML = "";
            minorDiv.classList.add('hidden'); adultDiv.classList.remove('hidden');
            minorDiv.querySelector('input').required = false; adultDiv.querySelector('input').required = true;
        }
    }
</script>

</body>
</html>