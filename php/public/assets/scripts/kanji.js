export function setupKanji() {
  const gradeSelect = document.getElementById("grade");
  const container = document.getElementById("kanjiContainer");
  const modal = document.getElementById("kanjiModal");
  if (!container || !modal) return;

  const modalBody = modal.querySelector(".modal-body");
  const bsModal = new bootstrap.Modal(modal);

  async function loadKanjis(grade) {
    container.innerHTML = "<p>Chargement...</p>";

    try {
      const res = await fetch(`https://kanjiapi.dev/v1/kanji/grade-${grade}`);
      if (!res.ok) throw new Error("Impossible de récupérer les kanjis");
      const kanjis = await res.json();

      if (!kanjis.length) {
        container.innerHTML = "<p>Aucun kanji trouvé.</p>";
        return;
      }

      container.innerHTML = "";
      kanjis.forEach((k) => {
        const span = document.createElement("span");
        span.className = "kanji btn btn-outline-danger";
        span.textContent = k;
        span.dataset.kanji = k;
        container.appendChild(span);
      });
    } catch (err) {
      container.innerHTML = `<p>Erreur : ${err.message}</p>`;
    }
  }

  async function showKanjiDetails(kanji) {
    modalBody.innerHTML = "<p>Chargement...</p>";
    bsModal.show();

    try {
      const res = await fetch(`https://kanjiapi.dev/v1/kanji/${kanji}`);
      if (!res.ok) throw new Error("Impossible de récupérer le kanji");
      const data = await res.json();

      let html = `<div class="table-responsive"><table class="table table-bordered table-hover align-middle"><tbody>`;
      html += `<tr><th>Kanji</th><td>${data.kanji}</td></tr>`;
      html += `<tr><th>Significations</th><td>${data.meanings.join(
        ", "
      )}</td></tr>`;
      html += `<tr><th>Lecture On</th><td>${
        data.on_readings.length ? data.on_readings.join(", ") : "—"
      }</td></tr>`;
      html += `<tr><th>Lecture Kun</th><td>${
        data.kun_readings.length ? data.kun_readings.join(", ") : "—"
      }</td></tr>`;
      html += `<tr><th>Traits</th><td>${data.stroke_count}</td></tr>`;
      html += `</tbody></table></div>`;

      modalBody.innerHTML = html;
    } catch (err) {
      modalBody.innerHTML = `<p>Erreur : ${err.message}</p>`;
    }
  }

  loadKanjis(1);

  gradeSelect.addEventListener("change", () => loadKanjis(gradeSelect.value));

  container.addEventListener("click", (e) => {
    if (e.target.classList.contains("kanji")) {
      showKanjiDetails(e.target.dataset.kanji);
    }
  });
}
