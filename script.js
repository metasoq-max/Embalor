const box = document.getElementById("box3d");
const colorInput = document.getElementById("boxColor");
const widthInput = document.getElementById("boxWidth");
const heightInput = document.getElementById("boxHeight");
const depthInput = document.getElementById("boxDepth");
const designUpload = document.getElementById("designUpload");
const requestsList = document.getElementById("requestsList");

const faces = document.querySelectorAll(".face");

function updateBox() {
  box.style.width = `${widthInput.value}px`;
  box.style.height = `${heightInput.value}px`;
  box.style.setProperty("--depth", `${depthInput.value}px`);

  faces.forEach((face) => {
    face.style.backgroundColor = colorInput.value;
  });
}

[colorInput, widthInput, heightInput, depthInput].forEach((control) => {
  control.addEventListener("input", updateBox);
});

function addRequest(text) {
  const item = document.createElement("li");
  item.textContent = `${text} - ${new Date().toLocaleString("ar")}`;
  requestsList.prepend(item);
}

designUpload.addEventListener("change", (event) => {
  const [file] = event.target.files;
  if (!file) {
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    faces.forEach((face, index) => {
      if (index === 0 || index === 1) {
        face.style.backgroundImage = `url(${reader.result})`;
      }
    });

    addRequest(`تم تحميل تصميم: ${file.name}`);
  };

  reader.readAsDataURL(file);
});

document.getElementById("productionForm").addEventListener("submit", (event) => {
  event.preventDefault();
  const formData = new FormData(event.target);
  addRequest(`طلب تنفيذ من ${formData.get("name")} لمنتج ${formData.get("product")}`);
  alert("تم إرسال طلب التنفيذ بنجاح. سيتواصل فريق Embalor معك قريبًا.");
  event.target.reset();
});

document.getElementById("contactForm").addEventListener("submit", (event) => {
  event.preventDefault();
  const formData = new FormData(event.target);
  addRequest(`طلب تواصل من ${formData.get("company")} عبر ${formData.get("name")}`);
  alert("تم إرسال طلب التواصل بنجاح. سيقوم الفريق بالرد عليك قريبًا.");
  event.target.reset();
});

updateBox();
