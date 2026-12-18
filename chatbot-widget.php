
<?php
if (defined('HP_CHATBOT_WIDGET_LOADED')) {
    return;
}
define('HP_CHATBOT_WIDGET_LOADED', true);
?>
<style>
#hp-chatbot-root {
    position: fixed;
    right: 22px;
    bottom: 22px;
    z-index: 9999;
    font-family: 'Segoe UI', Arial, sans-serif;
}

#hp-chatbot-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #087f83, #12b89a);
    color: #ffffff;
    box-shadow: 0 10px 26px rgba(8, 127, 131, 0.35);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    position: relative;
}

#hp-chatbot-toggle:hover {
    transform: translateY(-3px) scale(1.04);
    box-shadow: 0 14px 30px rgba(8, 127, 131, 0.45);
}

#hp-chatbot-badge {
    position: absolute;
    top: -3px;
    right: -2px;
    background: #172b4d;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 6px;
    border-radius: 999px;
    border: 2px solid #ffffff;
    letter-spacing: 0.3px;
}

#hp-chatbot-window {
    position: absolute;
    right: 0;
    bottom: 74px;
    width: 365px;
    max-width: calc(100vw - 28px);
    height: 500px;
    max-height: calc(100vh - 110px);
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 18px 45px rgba(16, 31, 57, 0.22);
    border: 1px solid #e1eff1;
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: hpChatFadeUp 0.22s ease;
}

#hp-chatbot-window.hp-open {
    display: flex;
}

@keyframes hpChatFadeUp {
    from {
        opacity: 0;
        transform: translateY(12px) scale(0.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.hp-chat-header {
    background: linear-gradient(135deg, #087f83, #12b89a);
    color: #ffffff;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.hp-chat-title-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}

.hp-chat-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.hp-chat-title-wrap h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.2;
}

.hp-chat-status {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    opacity: 0.92;
    margin-top: 2px;
}

.hp-chat-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #8fffe2;
    display: inline-block;
}

.hp-chat-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}

.hp-chat-icon-btn {
    background: rgba(255, 255, 255, 0.18);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    width: 30px;
    height: 30px;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.hp-chat-icon-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

#hp-chatbot-messages {
    flex: 1;
    padding: 14px;
    overflow-y: auto;
    background: #f5fafb;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.hp-msg-row {
    display: flex;
    flex-direction: column;
    max-width: 86%;
}

.hp-msg-row.hp-user {
    align-self: flex-end;
    align-items: flex-end;
}

.hp-msg-row.hp-bot {
    align-self: flex-start;
    align-items: flex-start;
}

.hp-msg-bubble {
    padding: 10px 13px;
    border-radius: 14px;
    font-size: 13.5px;
    line-height: 1.5;
    white-space: pre-line;
    word-break: break-word;
}

.hp-msg-row.hp-user .hp-msg-bubble {
    background: #172b4d;
    color: #ffffff;
    border-bottom-right-radius: 4px;
}

.hp-msg-row.hp-bot .hp-msg-bubble {
    background: #ffffff;
    color: #1d3549;
    border: 1px solid #dfeef0;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 8px rgba(16, 31, 57, 0.04);
}

.hp-msg-links {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 7px;
}

.hp-msg-link {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 8px;
    background: #e6f7f5;
    color: #087f83;
    border: 1px solid #bce8e2;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
}

.hp-msg-link:hover {
    background: #087f83;
    color: #ffffff;
}

#hp-chatbot-suggestions {
    padding: 8px 12px;
    background: #ffffff;
    border-top: 1px solid #eaf2f3;
    display: flex;
    gap: 6px;
    overflow-x: auto;
    scrollbar-width: thin;
}

.hp-chip-btn {
    border: 1px solid #cbe6e3;
    background: #f3fbfa;
    color: #087f83;
    border-radius: 999px;
    padding: 6px 11px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s;
}

.hp-chip-btn:hover {
    background: #087f83;
    color: #ffffff;
    border-color: #087f83;
}

#hp-chatbot-form {
    display: flex;
    gap: 8px;
    padding: 10px 12px;
    background: #ffffff;
    border-top: 1px solid #e5eff0;
}

#hp-chatbot-input {
    flex: 1;
    border: 1px solid #d5e5e7;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 13.5px;
    outline: none;
    color: #172b4d;
    background: #fbfdfe;
}

#hp-chatbot-input:focus {
    border-color: #087f83;
    background: #ffffff;
}

#hp-chatbot-send {
    border: none;
    border-radius: 10px;
    background: #087f83;
    color: #ffffff;
    padding: 0 15px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
}

#hp-chatbot-send:hover:not(:disabled) {
    background: #12b89a;
}

#hp-chatbot-send:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.hp-typing {
    font-style: italic;
    color: #607883;
}

@media (max-width: 480px) {
    #hp-chatbot-root {
        right: 14px;
        bottom: 14px;
    }

    #hp-chatbot-window {
        width: calc(100vw - 28px);
        height: 72vh;
    }
}
</style>

<div id="hp-chatbot-root">
    <div id="hp-chatbot-window" role="dialog" aria-label="Healthcare Plus Assistant">
        <div class="hp-chat-header">
            <div class="hp-chat-title-wrap">
                <div class="hp-chat-avatar" aria-hidden="true">✚</div>
                <div>
                    <h4>Healthcare Plus AI</h4>
                    <div class="hp-chat-status">
                        <span class="hp-chat-dot"></span>
                        <span>Online Assistant</span>
                    </div>
                </div>
            </div>
            <div class="hp-chat-actions">
                <button type="button" id="hp-chatbot-clear" class="hp-chat-icon-btn" title="Clear chat" aria-label="Clear chat">↺</button>
                <button type="button" id="hp-chatbot-close" class="hp-chat-icon-btn" title="Close chat" aria-label="Close chat">✕</button>
            </div>
        </div>

        <div id="hp-chatbot-messages"></div>
        <div id="hp-chatbot-suggestions"></div>

        <form id="hp-chatbot-form" autocomplete="off">
            <input
                type="text"
                id="hp-chatbot-input"
                placeholder="Ask about services, doctors, booking..."
                maxlength="500"
                required
            >
            <button type="submit" id="hp-chatbot-send">Send</button>
        </form>
    </div>

    <button type="button" id="hp-chatbot-toggle" aria-label="Open Healthcare Plus Assistant" aria-expanded="false">
        <span aria-hidden="true">💬</span>
        <span id="hp-chatbot-badge">Help</span>
    </button>
</div>

<script>
(function () {
    const STORAGE_KEY = 'hp_chatbot_history_v1';
    const OPEN_KEY = 'hp_chatbot_open_v1';

    const toggleBtn = document.getElementById('hp-chatbot-toggle');
    const closeBtn = document.getElementById('hp-chatbot-close');
    const clearBtn = document.getElementById('hp-chatbot-clear');
    const badgeEl = document.getElementById('hp-chatbot-badge');
    const chatWindow = document.getElementById('hp-chatbot-window');
    const messagesEl = document.getElementById('hp-chatbot-messages');
    const suggestionsEl = document.getElementById('hp-chatbot-suggestions');
    const formEl = document.getElementById('hp-chatbot-form');
    const inputEl = document.getElementById('hp-chatbot-input');
    const sendBtn = document.getElementById('hp-chatbot-send');

    const defaultGreeting = {
        sender: 'bot',
        text: 'Hello! I am the Healthcare Plus Assistant. Ask me about our services, doctors, appointment timings, or your booking status. You can also book an appointment here.',
        links: [
            { label: 'Explore Services', url: 'services.php' }
        ]
    };

    const defaultSuggestions = [
        'Our Services',
        'Book Appointment',
        'Available Doctors',
        'My Appointments',
        'Emergency Help'
    ];

    const departments = {
        'General Medicine': ['Dr. Amit Patel', 'Dr. Neha Shah'],
        'Cardiology': ['Dr. Rahul Mehta', 'Dr. Priya Desai'],
        'Dentistry': ['Dr. Karan Shah', 'Dr. Riya Patel'],
        'Emergency': ['Emergency Duty Doctor'],
        'Laboratory': ['Laboratory Specialist'],
        'Pharmacy': ['Pharmacist']
    };

    const timeSlots = [
        '09:00 AM',
        '10:00 AM',
        '11:00 AM',
        '12:00 PM',
        '02:00 PM',
        '03:00 PM',
        '04:00 PM',
        '05:00 PM'
    ];

    let history = [];
    let bookingStep = null;
    let booking = {};

    try {
        const saved = sessionStorage.getItem(STORAGE_KEY);

        if (saved) {
            const parsed = JSON.parse(saved);

            if (Array.isArray(parsed) && parsed.length > 0) {
                history = parsed;
            }
        }
    } catch (e) {
        history = [];
    }

    if (history.length === 0) {
        history = [defaultGreeting];
    }

    function saveHistory() {
        try {
            sessionStorage.setItem(
                STORAGE_KEY,
                JSON.stringify(history.slice(-40))
            );
        } catch (e) {
            // Ignore storage errors
        }
    }

    function isSafeRelativeUrl(url) {
        return typeof url === 'string' &&
            /^[a-z0-9\-_]+\.php(\?[a-z0-9=&_\-]+)?$/i.test(url);
    }

    function appendMessageElement(item) {
        const row = document.createElement('div');

        row.className =
            'hp-msg-row ' +
            (item.sender === 'user' ? 'hp-user' : 'hp-bot');

        const bubble = document.createElement('div');
        bubble.className = 'hp-msg-bubble';
        bubble.textContent = item.text || '';

        row.appendChild(bubble);

        if (
            item.sender === 'bot' &&
            Array.isArray(item.links) &&
            item.links.length > 0
        ) {
            const linksWrap = document.createElement('div');
            linksWrap.className = 'hp-msg-links';

            item.links.forEach(function (linkItem) {
                if (!linkItem || !isSafeRelativeUrl(linkItem.url)) {
                    return;
                }

                const a = document.createElement('a');
                a.className = 'hp-msg-link';
                a.href = linkItem.url;
                a.textContent = (linkItem.label || 'Open') + ' →';

                linksWrap.appendChild(a);
            });

            if (linksWrap.children.length > 0) {
                row.appendChild(linksWrap);
            }
        }

        messagesEl.appendChild(row);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function addMessage(text, sender, links) {
        const item = {
            sender: sender || 'bot',
            text: String(text || ''),
            links: links || []
        };

        history.push(item);
        saveHistory();
        appendMessageElement(item);
    }

    function renderSuggestions(list) {
        suggestionsEl.innerHTML = '';

        const items =
            Array.isArray(list) && list.length > 0
                ? list
                : defaultSuggestions;

        items.forEach(function (label) {
            const btn = document.createElement('button');

            btn.type = 'button';
            btn.className = 'hp-chip-btn';
            btn.textContent = label;

            btn.addEventListener('click', function () {
                sendMessage(label);
            });

            suggestionsEl.appendChild(btn);
        });
    }

    function renderAllMessages() {
        messagesEl.innerHTML = '';
        history.forEach(appendMessageElement);
    }

    function setOpen(open) {
        if (open) {
            chatWindow.classList.add('hp-open');
            toggleBtn.setAttribute('aria-expanded', 'true');

            if (badgeEl) {
                badgeEl.style.display = 'none';
            }

            setTimeout(function () {
                inputEl.focus();
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }, 50);

        } else {
            chatWindow.classList.remove('hp-open');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }

        try {
            sessionStorage.setItem(OPEN_KEY, open ? '1' : '0');
        } catch (e) {
            // Ignore storage errors
        }
    }

    function startBooking() {
        booking = {};
        bookingStep = 'department';

        addMessage(
            'Great! I can help you request an appointment. Please choose a department.'
        );

        renderSuggestions(Object.keys(departments));
    }

    function askDoctor() {
        bookingStep = 'doctor';

        addMessage(
            'Please choose your doctor for ' + booking.department + '.'
        );

        renderSuggestions(departments[booking.department] || []);
    }

    function askDate() {
        bookingStep = 'date';

        addMessage(
            'Please type your preferred appointment date in YYYY-MM-DD format.'
        );

        renderSuggestions([]);
        inputEl.placeholder = 'Example: 2026-12-15';
    }

    function askTime() {
        bookingStep = 'time';

        addMessage(
            'Please select an appointment time. These are requested time slots; final availability is checked when you submit.'
        );

        renderSuggestions(timeSlots);
    }

    function askPhone() {
        bookingStep = 'phone';

        addMessage('Please enter your contact phone number.');

        renderSuggestions([]);
        inputEl.placeholder = 'Phone number';
    }

    function askProblem() {
        bookingStep = 'problem';

        addMessage(
            'Briefly describe the reason for your appointment. Do not include emergency symptoms here; seek urgent medical care for emergencies.'
        );

        inputEl.placeholder = 'Reason for appointment';
    }

    function askConfirmation() {
        bookingStep = 'confirm';

        addMessage(
            'Please review your appointment request:\n' +
            'Department: ' + booking.department + '\n' +
            'Doctor: ' + booking.doctor + '\n' +
            'Date: ' + booking.date + '\n' +
            'Time: ' + booking.time + '\n' +
            'Phone: ' + booking.phone + '\n' +
            'Reason: ' + booking.problem + '\n\n' +
            'Choose Confirm to submit this request.'
        );

        renderSuggestions([
            'Confirm Booking',
            'Cancel Booking'
        ]);
    }

    
    function validDate(value) {
    // Only accept YYYY-MM-DD format
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return false;
    }

    const parts = value.split('-').map(Number);

    const year = parts[0];
    const month = parts[1];
    const day = parts[2];

    // Create date using local timezone
    const selectedDate = new Date(year, month - 1, day);

    // Reject impossible dates such as 2026-02-30
    if (
        selectedDate.getFullYear() !== year ||
        selectedDate.getMonth() !== month - 1 ||
        selectedDate.getDate() !== day
    ) {
        return false;
    }

    // Get today's date in local timezone
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    // Compare dates without UTC conversion
    return selectedDate >= today;
  }
     async function submitBooking() {
        bookingStep = 'saving';
        renderSuggestions([]);

        addMessage('Submitting your appointment request...');

        sendBtn.disabled = true;

        try {
            const response = await fetch('chatbot_booking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(booking)
            });

            const data = await response.json();

            if (data.login_required) {
                addMessage(
                    data.message || 'Please login before booking.',
                    'bot',
                    [{ label: 'Login', url: 'login.php' }]
                );

                bookingStep = null;
                renderSuggestions(defaultSuggestions);
                return;
            }

            if (data.success) {
                addMessage(
                    'Your appointment request was submitted successfully!\n' +
                    'Booking ID: ' + (data.booking_id || 'Pending ID') + '\n' +
                    'Doctor: ' + (data.doctor || booking.doctor) + '\n' +
                    'Date: ' + (data.date || booking.date) + '\n' +
                    'Time: ' + (data.time || booking.time) + '\n' +
                    'Status: ' + (data.status || 'Pending')
                );

                bookingStep = null;
                booking = {};

                renderSuggestions([
                    'Book Appointment',
                    'My Appointments',
                    'Our Services'
                ]);

            } else {
                addMessage(
                    data.message ||
                    'Could not submit your appointment. Please try another time.'
                );

                if (
                    data.message &&
                    /already booked|not available|slot/i.test(data.message)
                ) {
                    askTime();
                } else {
                    bookingStep = 'confirm';

                    renderSuggestions([
                        'Confirm Booking',
                        'Cancel Booking'
                    ]);
                }
            }

        } catch (error) {
            addMessage(
                'Unable to connect to the booking server. Please check that chatbot_booking.php exists and try again.'
            );

            bookingStep = 'confirm';

            renderSuggestions([
                'Confirm Booking',
                'Cancel Booking'
            ]);

        } finally {
            sendBtn.disabled = false;
            inputEl.placeholder =
                'Ask about services, doctors, booking...';

            inputEl.focus();
        }
    }

    async function handleBookingMessage(clean) {
        if (bookingStep === 'department') {

            if (
                !Object.prototype.hasOwnProperty.call(
                    departments,
                    clean
                )
            ) {
                addMessage(
                    'Please select one of the department buttons.'
                );

                renderSuggestions(Object.keys(departments));
                return;
            }

            booking.department = clean;
            askDoctor();

        } else if (bookingStep === 'doctor') {

            if (
                !(departments[booking.department] || []).includes(clean)
            ) {
                addMessage(
                    'Please select a doctor from the buttons shown.'
                );

                renderSuggestions(departments[booking.department] || []);
                return;
            }

            booking.doctor = clean;
            askDate();

        } else if (bookingStep === 'date') {

            if (!validDate(clean)) {
                addMessage(
                    'That date is not valid. Please enter today or a future date as YYYY-MM-DD.'
                );
                return;
            }

            booking.date = clean;
            askTime();

        } else if (bookingStep === 'time') {

            if (!timeSlots.includes(clean)) {
                addMessage(
                    'Please choose one of the displayed time buttons.'
                );

                renderSuggestions(timeSlots);
                return;
            }

            booking.time = clean;
            askPhone();

        } else if (bookingStep === 'phone') {

            if (!/^[0-9+()\-\s]{10,20}$/.test(clean)) {
                addMessage(
                    'Please enter a valid phone number (10–20 characters).'
                );
                return;
            }

            booking.phone = clean;
            askProblem();

        } else if (bookingStep === 'problem') {

            if (clean.length < 3) {
                addMessage(
                    'Please enter a little more detail about the reason for your appointment.'
                );
                return;
            }

            booking.problem = clean;
            askConfirmation();

        } else if (bookingStep === 'confirm') {

            if (clean.toLowerCase() === 'confirm booking') {
                await submitBooking();

            } else if (clean.toLowerCase() === 'cancel booking') {
                booking = {};
                bookingStep = null;

                addMessage(
                    'Your appointment request was cancelled. You can start again whenever you are ready.'
                );

                renderSuggestions(defaultSuggestions);

            } else {
                addMessage(
                    'Please choose Confirm Booking or Cancel Booking.'
                );

                renderSuggestions([
                    'Confirm Booking',
                    'Cancel Booking'
                ]);
            }
        }
    }

    async function sendMessage(text) {
        const clean = (text || '').trim();

        if (!clean || sendBtn.disabled) {
            return;
        }

        addMessage(clean, 'user');
        inputEl.value = '';

        if (bookingStep) {
            await handleBookingMessage(clean);
            return;
        }

        if (
            /^(book appointment|appointment booking|i want to book|book)$/i.test(clean) ||
            (/appointment/i.test(clean) && /book/i.test(clean))
        ) {
            startBooking();
            return;
        }

        sendBtn.disabled = true;

        const typingRow = document.createElement('div');
        typingRow.className = 'hp-msg-row hp-bot';

        const typingBubble = document.createElement('div');
        typingBubble.className = 'hp-msg-bubble hp-typing';
        typingBubble.textContent = 'Typing...';

        typingRow.appendChild(typingBubble);
        messagesEl.appendChild(typingRow);
        messagesEl.scrollTop = messagesEl.scrollHeight;

        try {
            const res = await fetch('chatbot_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: clean
                })
            });

            const data = await res.json();

            typingRow.remove();

            addMessage(
                data.reply ||
                'Sorry, I could not process that request.',
                'bot',
                Array.isArray(data.links) ? data.links : []
            );

            renderSuggestions(
                data.suggestions || defaultSuggestions
            );

        } catch (err) {
            typingRow.remove();

            addMessage(
                'Unable to reach the assistant server right now. Please make sure Apache/XAMPP is running.',
                'bot',
                [{ label: 'Contact Us', url: 'contact.php' }]
            );

            renderSuggestions(defaultSuggestions);

        } finally {
            sendBtn.disabled = false;
            inputEl.focus();
        }
    }

    toggleBtn.addEventListener('click', function () {
        setOpen(!chatWindow.classList.contains('hp-open'));
    });

    closeBtn.addEventListener('click', function () {
        setOpen(false);
    });

    clearBtn.addEventListener('click', function () {
        history = [defaultGreeting];
        booking = {};
        bookingStep = null;

        saveHistory();
        renderAllMessages();
        renderSuggestions(defaultSuggestions);
    });

    formEl.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage(inputEl.value);
    });

    renderAllMessages();
    renderSuggestions(defaultSuggestions);

    try {
        if (sessionStorage.getItem(OPEN_KEY) === '1') {
            setOpen(true);
        }
    } catch (e) {
        // Ignore storage errors
    }
})();
</script>
