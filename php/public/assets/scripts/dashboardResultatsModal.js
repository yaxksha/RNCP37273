export function setupResultModal() {
  const modal = document.getElementById("resultatModal");
  if (!modal) return;

  const modalBody = modal.querySelector(".modal-body");

  document.querySelectorAll(".voir-resultat-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      const resultatsJSON = this.dataset.resultats;
      let resultats = [];

      try {
        resultats = JSON.parse(resultatsJSON);
      } catch (e) {
        modalBody.innerHTML = "<p>Impossible de charger les résultats.</p>";
        return;
      }

      if (Object.keys(resultats).length === 0) {
        modalBody.innerHTML = "<p>Aucun résultat disponible.</p>";
        return;
      }

      let html = '<div class="table-responsive">';
      html += '<table class="table table-bordered table-hover align-middle">';
      html += '<thead class="table-danger text-center"><tr>';
      html += "<th>Kana</th><th>Réponse</th><th>Romaji attendu</th>";
      html += "</tr></thead><tbody>";

      for (let kana in resultats) {
        const r = resultats[kana];
        const correctClass = r.correct ? "table-success" : "table-danger";
        html += `<tr class="${correctClass}">`;
        html += `<td>${kana}</td>`;
        html += `<td>${r.reponse || "-"}</td>`;
        html += `<td>${r.romaji}</td>`;
        html += "</tr>";
      }

      html += "</tbody></table></div>";
      modalBody.innerHTML = html;
    });
  });
}
