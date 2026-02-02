export function setupSignalModal() {
  const signalModal = document.getElementById("signalModal");
  if (!signalModal) return;

  signalModal.addEventListener("show.bs.modal", (event) => {
    const button = event.relatedTarget;
    const messageId = button.getAttribute("data-message-id");
    document.getElementById("signal-id-message").value = messageId;
  });
}
