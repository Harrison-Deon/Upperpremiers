// public/js/ai.js
document.addEventListener('DOMContentLoaded', function () {
    const helpBtn = document.getElementById('ai-help-btn');
    const chat = document.getElementById('ai-chat');
    const closeBtn = document.getElementById('ai-close');
    const messages = document.getElementById('ai-messages');

    const yesno = document.getElementById('ai-yesno');
    const yesBtn = document.getElementById('ai-yes');
    const noBtn = document.getElementById('ai-no');

    const servicesContainer = document.getElementById('ai-services');
    const serviceListEl = document.getElementById('ai-service-list');

    const contactArea = document.getElementById('ai-contact');
    const contactInput = document.getElementById('ai-contact-input');
    const submitContactBtn = document.getElementById('ai-submit-contact');
    const noteInput = document.getElementById('ai-user-note');

    const noFlow = document.getElementById('ai-no-flow');
    const successArea = document.getElementById('ai-success');

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Service list (exact from your spec)
    const SERVICES = [
        "Proctored exams",
        "Online classes",
        "Essays",
        "Lab reports",
        "Shadow health",
        "Sentinel Clinical Simulation",
        "College algebra",
        "WGU class and proctored exams",
        "TEAS ATI",
        "Hesi A2",
        "Sophia classes & exams",
        "Straightliner courses",
        "Full semester and school help"
    ];

    const DEFAULT_BOT_MESSAGE = `Thank you for contacting UpperPremiers! Please let us know how we can help you.
✍ Proctored exams
✍ Online classes
✍ Essays
✍ Lab reports
✍ Shadow health
✍ Sentinel Clinical Simulation
✍ College algebra
✍ WGU class and proctored exams
✍ TEAS ATI
✍Hesi A2
✍ Sophia classes & exams
✍ Straightliner courses
✍Full semester and school help💃
PAY AFTER TEST IS COMPLETE 💯.`;

    // helper to add message
    function appendBotMessage(text) {
        const div = document.createElement('div');
        div.className = 'bot-message';
        div.innerHTML = `<div class="bubble" style="background:#f8f8ff;padding:8px;border-radius:8px">${escapeHtml(text).replace(/\n/g,'<br>')}</div>`;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }
    function appendUserMessage(text) {
        const div = document.createElement('div');
        div.className = 'user-message';
        div.innerHTML = `<div class="bubble">${escapeHtml(text)}</div>`;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }
    function escapeHtml(unsafe) {
        return unsafe
            .replaceAll('&','&amp;')
            .replaceAll('<','&lt;')
            .replaceAll('>','&gt;');
    }

    // open / close handlers
    helpBtn.addEventListener('click', () => {
        chat.setAttribute('aria-hidden', 'false');
        chat.classList.add('show');

        // If messages empty, show initial bot message and Yes/No
        if (messages.children.length === 0) {
            appendBotMessage(DEFAULT_BOT_MESSAGE);
            setTimeout(() => {
                yesno.classList.remove('hidden');
            }, 250);
        }
    });
    closeBtn.addEventListener('click', () => {
        chat.setAttribute('aria-hidden', 'true');
        chat.classList.remove('show');
    });

    // Yes/No
    yesBtn.addEventListener('click', () => {
        appendUserMessage('Yes, I need assistance');
        yesno.classList.add('hidden');
        // show service list
        renderServices();
        servicesContainer.classList.remove('hidden');
    });

    noBtn.addEventListener('click', () => {
        appendUserMessage('No, I do not need assistance');
        yesno.classList.add('hidden');
        // show email and message
        appendBotMessage('For other inquiries or anything not listed, please contact:');
        noFlow.classList.remove('hidden');
        // show the email message visually in the message log as well
        appendBotMessage('proctoredexamtakers@upperpremiers.com, please send us an email for other inquiries.');
    });

    // Render services
    function renderServices() {
        serviceListEl.innerHTML = '';
        SERVICES.forEach(s => {
            const li = document.createElement('li');
            li.textContent = s;
            li.addEventListener('click', () => onServiceChosen(s));
            serviceListEl.appendChild(li);
        });
    }

    let selectedService = null;

    function onServiceChosen(serviceName) {
        selectedService = serviceName;
        appendUserMessage(`Service: ${serviceName}`);
        servicesContainer.classList.add('hidden');
        // show contact form
        contactArea.classList.remove('hidden');
        contactInput.placeholder = "Enter email or phone";
        contactInput.focus();
    }

    // Submit contact
    submitContactBtn.addEventListener('click', submitContact);
    function submitContact() {
        if (!selectedService) {
            alert('Please select a service first.');
            return;
        }
        const method = document.querySelector('input[name="contact_method"]:checked').value;
        const contactValue = contactInput.value.trim();
        const note = noteInput.value.trim();

        if (!contactValue) {
            alert('Please enter your email or phone number.');
            return;
        }
        if (method === 'email' && !validateEmail(contactValue)) {
            alert('Please enter a valid email.');
            return;
        }
        if (method === 'phone' && !validatePhone(contactValue)) {
            alert('Please enter a valid phone number.');
            return;
        }

        appendBotMessage('Thanks — submitting your request...');
        appendUserMessage(contactValue);

        fetch('/ai/inquiries', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                needs_help: true,
                service: selectedService,
                contact_method: method,
                contact_value: contactValue,
                user_note: note
            })
        })
        .then(r => r.json())
        .then(json => {
            if (json.success) {
                contactArea.classList.add('hidden');
                successArea.classList.remove('hidden');
                appendBotMessage('We will reach out to you in next few minutes.');
            } else {
                alert(json.message || 'Error submitting. Please try again.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error submitting your request.');
        });
    }

    function validateEmail(e){
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
    }
    function validatePhone(p){
        const cleaned = p.replace(/[^\d]/g,'');
        return cleaned.length >= 7 && cleaned.length <= 15;
    }
});
