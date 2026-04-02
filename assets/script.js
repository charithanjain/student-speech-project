function speakName(name) {
  fetch("speech.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ text: name }),
  })
    .then((res) => res.blob())
    .then((audio) => {
      const url = URL.createObjectURL(audio);
      const a = new Audio(url);
      a.play();
    });
}

function openEditModal(student) {
  document.getElementById("edit_id").value = student.id;
  document.getElementById("edit_name").value = student.student_name;
  document.getElementById("edit_usn").value = student.usn;
  document.getElementById("edit_branch").value = student.branch;
  document.getElementById("edit_year").value = student.year;
  document.getElementById("edit_section").value = student.section;
  document.getElementById("edit_phone").value = student.phone;
  document.getElementById("edit_address").value = student.address;

  document.getElementById("modal").style.display = "block";
}

function closeModal() {
  document.getElementById("modal").style.display = "none";
}
