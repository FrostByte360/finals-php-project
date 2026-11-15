/* ========================================
   MESSAGING SYSTEM - SAMPLE DATA
======================================== */

const CONVERSATIONS_KEY = "boardingHouseConversations";
const MESSAGES_KEY = "boardingHouseMessages";

const sampleConversations = [
  {
    id: 1,
    propertyId: 1,
    propertyName: "Julian's Boarding House",

    boarderId: "boarder_1",
    boarderName: "Mark",

    landlordId: "landlord_1",
    landlordName: "Julian Santos",
  },

  {
    id: 2,
    propertyId: 2,
    propertyName: "Julian's Second Property",

    boarderId: "boarder_1",
    boarderName: "Mark",

    landlordId: "landlord_1",
    landlordName: "Julian Santos",
  },

  {
    id: 3,
    propertyId: 1,
    propertyName: "Julian's Boarding House",

    boarderId: "boarder_2",
    boarderName: "Alex",

    landlordId: "landlord_1",
    landlordName: "Julian Santos",
  },
];

const sampleMessages = [
  {
    id: 1,
    conversationId: 1,
    senderId: "boarder_1",
    content: "Hello! Is the room still available?",
    sentAt: "2026-11-13T09:00:00",
  },

  {
    id: 2,
    conversationId: 1,
    senderId: "landlord_1",
    content: "Good morning! Yes, we currently have an available room.",
    sentAt: "2026-11-13T09:05:00",
  },

  {
    id: 3,
    conversationId: 1,
    senderId: "boarder_1",
    content: "May I ask how much the monthly rent is?",
    sentAt: "2026-11-13T09:10:00",
  },

  {
    id: 4,
    conversationId: 2,
    senderId: "boarder_1",
    content:
      "Good afternoon! I would like to inquire about your second property.",
    sentAt: "2026-11-13T10:00:00",
  },

  {
    id: 5,
    conversationId: 3,
    senderId: "boarder_2",
    content: "Hello! Do you allow room reservations?",
    sentAt: "2026-11-13T11:00:00",
  },
];

/* ========================================
   INITIALIZE LOCAL STORAGE
======================================== */

function initializeMessaging() {
  if (localStorage.getItem(CONVERSATIONS_KEY) === null) {
    localStorage.setItem(
      CONVERSATIONS_KEY,
      JSON.stringify(sampleConversations),
    );
  }

  if (localStorage.getItem(MESSAGES_KEY) === null) {
    localStorage.setItem(MESSAGES_KEY, JSON.stringify(sampleMessages));
  }
}

function getConversations() {
  return JSON.parse(localStorage.getItem(CONVERSATIONS_KEY) || "[]");
}

function getMessages() {
  return JSON.parse(localStorage.getItem(MESSAGES_KEY) || "[]");
}

function saveMessages(messages) {
  localStorage.setItem(MESSAGES_KEY, JSON.stringify(messages));
}

/* ========================================
   CURRENT ACCOUNT INFORMATION
======================================== */

const currentRole = document.body.dataset.role;

const currentAccountId = document.body.dataset.accountId;

const conversationList = document.getElementById("conversationList");

const conversationSearch = document.getElementById("conversationSearch");

const conversationCount = document.getElementById("conversationCount");

const chatPlaceholder = document.getElementById("chatPlaceholder");

const activeChat = document.getElementById("activeChat");

const chatName = document.getElementById("chatName");

const chatProperty = document.getElementById("chatProperty");

const messageContainer = document.getElementById("messageContainer");

const messageForm = document.getElementById("messageForm");

const messageInput = document.getElementById("messageInput");

let selectedConversationId = null;

/* ========================================
   ACCOUNT CONVERSATION FILTER
======================================== */

function getAccountConversations() {
  const conversations = getConversations();

  if (currentRole === "admin") {
    return conversations.filter(
      (conversation) => conversation.landlordId === currentAccountId,
    );
  }

  return conversations.filter(
    (conversation) => conversation.boarderId === currentAccountId,
  );
}

/* ========================================
   GET LAST MESSAGE
======================================== */

function getLastMessage(conversationId) {
  const messages = getMessages().filter(
    (message) => message.conversationId === conversationId,
  );

  return messages.length > 0 ? messages[messages.length - 1] : null;
}

/* ========================================
   CONVERSATION LIST
======================================== */

function displayConversations(searchTerm = "") {
  conversationList.replaceChildren();

  const conversations = getAccountConversations();

  const filteredConversations = conversations.filter((conversation) => {
    const search = searchTerm.toLowerCase();

    const otherPerson =
      currentRole === "admin"
        ? conversation.boarderName
        : conversation.landlordName;

    return (
      conversation.propertyName.toLowerCase().includes(search) ||
      otherPerson.toLowerCase().includes(search)
    );
  });

  // Sort by most recent message

  filteredConversations.sort((a, b) => {
    const messageA = getLastMessage(a.id);
    const messageB = getLastMessage(b.id);

    const timeA = messageA ? new Date(messageA.sentAt).getTime() : 0;
    const timeB = messageB ? new Date(messageB.sentAt).getTime() : 0;

    return timeB - timeA;
  });

  conversationCount.textContent = filteredConversations.length;

  if (filteredConversations.length === 0) {
    const empty = document.createElement("p");

    empty.className = "conversation-empty";

    empty.textContent = "No conversations found.";

    conversationList.appendChild(empty);

    return;
  }

  filteredConversations.forEach((conversation) => {
    const otherPerson =
      currentRole === "admin"
        ? conversation.boarderName
        : conversation.landlordName;

    const lastMessage = getLastMessage(conversation.id);

    const button = document.createElement("button");

    button.type = "button";

    button.className = "conversation-item";

    if (conversation.id === selectedConversationId) {
      button.classList.add("selected");
    }

    const property = document.createElement("p");

    property.className = "conversation-property";

    property.textContent = conversation.propertyName;

    const name = document.createElement("h4");

    name.textContent = otherPerson;

    const preview = document.createElement("p");

    preview.textContent = lastMessage
      ? lastMessage.content
      : "No messages yet.";

    button.append(property, name, preview);

    button.addEventListener("click", function () {
      openConversation(conversation.id);
    });

    conversationList.appendChild(button);
  });
}

/* ========================================
   OPEN CONVERSATION
======================================== */

function openConversation(conversationId) {
  const conversation = getConversations().find(
    (item) => item.id === conversationId,
  );

  if (!conversation) return;

  selectedConversationId = conversationId;

  chatPlaceholder.hidden = true;

  activeChat.hidden = false;

  chatName.textContent =
    currentRole === "admin"
      ? conversation.boarderName
      : conversation.landlordName;

  chatProperty.textContent = conversation.propertyName;

  displayMessages(conversationId);

  displayConversations(conversationSearch.value);
}

/* ========================================
   DISPLAY MESSAGES
======================================== */

function displayMessages(conversationId) {
  messageContainer.replaceChildren();

  const messages = getMessages().filter(
    (message) => message.conversationId === conversationId,
  );

  messages.forEach((message) => {
    const row = document.createElement("div");

    const isSent = message.senderId === currentAccountId;

    row.className = isSent ? "message-row sent" : "message-row received";

    const bubble = document.createElement("div");

    bubble.className = "message-bubble";

    bubble.textContent = message.content;

    const time = document.createElement("span");

    time.className = "message-time";

    time.textContent = new Date(message.sentAt).toLocaleString([], {
      month: "short",
      day: "numeric",
      hour: "numeric",
      minute: "2-digit",
    });

    row.append(bubble, time);

    messageContainer.appendChild(row);
  });

  messageContainer.scrollTop = messageContainer.scrollHeight;
}

/* ========================================
   SEND MESSAGE
======================================== */

messageForm.addEventListener("submit", function (event) {
  event.preventDefault();

  const content = messageInput.value.trim();

  if (!content || selectedConversationId === null) {
    return;
  }

  const messages = getMessages();

  const newMessage = {
    id: Date.now(),

    conversationId: selectedConversationId,

    senderId: currentAccountId,

    content: content,

    sentAt: new Date().toISOString(),
  };

  messages.push(newMessage);

  saveMessages(messages);

  messageInput.value = "";

  displayMessages(selectedConversationId);

  displayConversations(conversationSearch.value);
});

/* ========================================
   SEARCH CONVERSATIONS
======================================== */

conversationSearch.addEventListener("input", function () {
  displayConversations(this.value);
});

/* ========================================
   STORAGE SYNCHRONIZATION
======================================== */

window.addEventListener("storage", function (event) {
  if (event.key === MESSAGES_KEY || event.key === CONVERSATIONS_KEY) {
    displayConversations(conversationSearch.value);

    if (selectedConversationId !== null) {
      const conversationStillExists = getAccountConversations().some(
        (conversation) => conversation.id === selectedConversationId,
      );

      if (conversationStillExists) {
        displayMessages(selectedConversationId);
      } else {
        selectedConversationId = null;

        activeChat.hidden = true;

        chatPlaceholder.hidden = false;
      }
    }
  }
});

/* ========================================
   INITIALIZE MESSAGING
======================================== */

/* ========================================
   INITIALIZE MESSAGING
======================================== */

// initializeMessaging();
let existingConversations = getConversations();

sampleConversations.forEach((sample) => {
  const alreadyExists = existingConversations.some(
    (conversation) => conversation.id === sample.id,
  );

  if (!alreadyExists) {
    existingConversations.push(sample);
  }
});

localStorage.setItem(CONVERSATIONS_KEY, JSON.stringify(existingConversations));

displayConversations();

// OPEN REQUESTED CONVERSATION FROM URL

const urlParameters = new URLSearchParams(window.location.search);

const requestedConversationId = Number(urlParameters.get("conversationId"));

if (requestedConversationId) {
  const conversationExists = getAccountConversations().some(
    (conversation) => conversation.id === requestedConversationId,
  );

  if (conversationExists) {
    openConversation(requestedConversationId);
  }
}
