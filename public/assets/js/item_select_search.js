document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("itemSearch");
  const selectBox   = document.getElementById("itemSelect");

  if (!searchInput || !selectBox) return;

  searchInput.addEventListener("keyup", function () {
    const keyword = this.value.toLowerCase();

    Array.from(selectBox.options).forEach(option => {
      if (option.value === "") return;

      option.style.display =
        option.text.toLowerCase().includes(keyword)
          ? "block"
          : "none";
    });
  });
});
