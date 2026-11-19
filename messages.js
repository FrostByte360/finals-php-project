/* ========================================
   CURRENT ACCOUNT INFORMATION
======================================== */

const currentRole = document.body.dataset.role;

const currentAccountId = Number(document.body.dataset.accountId);

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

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

let conversations = [];

let messages = [];

let selectedConversationId = null;

/* ========================================
   LOAD CONVERSATIONS FROM DATABASE
======================================== */

async function loadConversations() {
  try {
    const response = await fetch("fetch_conversations.php");

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to load conversations.");
    }

    conversations = data.conversations.map((conversation) => ({
      id: Number(conversation.conversation_id),

      propertyId: Number(conversation.property_id),

      propertyName: conversation.property_name,

      otherPersonId: Number(conversation.other_person_id),

      otherPersonName: conversation.other_person_name,

      lastMessage: conversation.last_message || "No messages yet.",

      lastMessageAt: conversation.last_message_at,
    }));

    displayConversations(conversationSearch.value);
  } catch (error) {
    console.error("Load conversations error:", error);

    conversationList.textContent = "Unable to load conversations.";

    conversationCount.textContent = "0";
  }
}

/* ========================================
   ACCOUNT CONVERSATION FILTER
======================================== */

/* ========================================
   ACCOUNT CONVERSATION FILTER
======================================== */

function getAccountConversations() {
  return conversations;
}

/* ========================================
   GET LAST MESSAGE
======================================== */

function getLastMessage(conversationId) {
  const conversation = conversations.find((item) => item.id === conversationId);

  if (!conversation || !conversation.lastMessageAt) {
    return null;
  }

  return {
    content: conversation.lastMessage,
    sentAt: conversation.lastMessageAt,
  };
}

/* ========================================
   CONVERSATION LIST
======================================== */

function displayConversations(searchTerm = "") {
  conversationList.replaceChildren();

  const search = searchTerm.toLowerCase();

  const filteredConversations = getAccountConversations().filter(
    (conversation) => {
      return (
        conversation.propertyName.toLowerCase().includes(search) ||
        conversation.otherPersonName.toLowerCase().includes(search)
      );
    },
  );

  // Sort by most recent message.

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

    name.textContent = conversation.otherPersonName;

    const preview = document.createElement("p");

    preview.textContent = conversation.lastMessage;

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

async function openConversation(conversationId) {
  const conversation = conversations.find((item) => item.id === conversationId);

  if (!conversation) return;

  selectedConversationId = conversationId;

  chatPlaceholder.hidden = true;

  activeChat.hidden = false;

  chatName.textContent = conversation.otherPersonName;

  chatProperty.textContent = conversation.propertyName;

  await loadMessages(conversationId);

  displayConversations(conversationSearch.value);
}

/* ========================================
   LOAD MESSAGES FROM DATABASE
======================================== */

async function loadMessages(conversationId) {
  try {
    const response = await fetch(
      "fetch_messages.php?conversationId=" + encodeURIComponent(conversationId),
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to load messages.");
    }

    // Ignore responses belonging to a conversation
    // that is no longer selected.

    if (selectedConversationId !== conversationId) {
      return;
    }

    messages = data.messages.map((message) => ({
      id: Number(message.message_id),

      conversationId: Number(message.conversation_id),

      senderId: Number(message.sender_id),

      content: message.message_content,

      sentAt: message.sent_at,
    }));

    displayMessages(conversationId);

    // Refresh the conversation preview.

    await loadConversations();
  } catch (error) {
    console.error("Load messages error:", error);

    messageContainer.textContent = "Unable to load messages.";
  }
}

/* ========================================
   DISPLAY MESSAGES
======================================== */

function displayMessages(conversationId) {
  messageContainer.replaceChildren();

  const conversationMessages = messages.filter(
    (message) => message.conversationId === conversationId,
  );

  conversationMessages.forEach((message) => {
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

messageForm.addEventListener("submit", async function (event) {
  event.preventDefault();

  const content = messageInput.value.trim();

  if (!content || selectedConversationId === null) {
    return;
  }

  if (content.length > 2000) {
    alert("Your message cannot exceed 2000 characters.");
    return;
  }

  try {
    const formData = new FormData();

    formData.append("conversation_id", selectedConversationId);

    formData.append("message_content", content);

    formData.append("csrf_token", csrfToken);

    const response = await fetch("process_send_message.php", {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || "Unable to send message.");
    }

    messageInput.value = "";

    // Retrieve the updated messages from MySQL.
    await loadMessages(selectedConversationId);
  } catch (error) {
    console.error("Send message error:", error);

    alert(error.message || "Unable to send your message.");
  }
});

/* ========================================
   SEARCH CONVERSATIONS
======================================== */

conversationSearch.addEventListener("input", function () {
  displayConversations(this.value);
});

/* ========================================
   INITIALIZE MESSAGING
======================================== */

async function initializeMessaging() {
  await loadConversations();

  // OPEN REQUESTED CONVERSATION FROM URL

  const urlParameters = new URLSearchParams(window.location.search);

  const requestedConversationId = Number(urlParameters.get("conversationId"));

  if (requestedConversationId) {
    const conversationExists = getAccountConversations().some(
      (conversation) => conversation.id === requestedConversationId,
    );

    if (conversationExists) {
      await openConversation(requestedConversationId);
    }
  }
}

initializeMessaging();
