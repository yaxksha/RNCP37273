import { setupFormValidation } from "./signup.js";
import { setupResultModal } from "./dashboardResultatsModal.js";
import { setupEditModal } from "./editMessageModal.js";
import { setupSignalModal } from "./signalMessageModal.js";
import { setupCarousel } from "./carousel.js";
import { setupKanji } from "./kanji.js";

document.addEventListener("DOMContentLoaded", () => {
  setupFormValidation();
  setupResultModal();
  setupEditModal();
  setupSignalModal();
  setupCarousel();
  setupKanji();
});
