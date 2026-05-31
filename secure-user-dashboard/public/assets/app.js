var tableBody = document.querySelector("#usersTable tbody");
var search = document.querySelector("#search");
var btnAdd = document.querySelector("#btnAdd");
var modal = document.querySelector("#userModal");
var form = document.querySelector("#userForm");
var formMsg = document.querySelector("#formMsg");
var csrf = document.querySelector("#csrf").value;

var fields = ["alias","first_name","last_name","email","password","role","phone","address_line1","address_line2","city","postal_code","country","notes","status"];
var usersCache = [];

function escapeHtml(s) {
  return String(s)
    .replaceAll("&","&amp;")
    .replaceAll("<","&lt;")
    .replaceAll(">","&gt;")
    .replaceAll('"',"&quot;")
    .replaceAll("'","&#039;");
}

function getVal(id) {
  return document.querySelector("#" + id).value.trim();
}

function setVal(id, v) {
  if (v === null || v === undefined) {
    document.querySelector("#" + id).value = "";
  } else {
    document.querySelector("#" + id).value = v;
  }
}

function renderTable(rows) {
  tableBody.innerHTML = "";

  for (var i = 0; i < rows.length; i++) {
    var u = rows[i];

    var phone = "";
    if (u.phone !== null && u.phone !== undefined) {
      phone = u.phone;
    } else {
      phone = "";
    }

    var tr = document.createElement("tr");
    tr.innerHTML = ""
      + "<td>" + escapeHtml(u.alias) + "</td>"
      + "<td>" + escapeHtml(u.first_name) + " " + escapeHtml(u.last_name) + "</td>"
      + "<td>" + escapeHtml(u.email) + "</td>"
      + "<td>" + escapeHtml(phone) + "</td>"
      + "<td><small>" + escapeHtml(u.status) + "</small></td>"
      + "<td>"
      + "  <button class='btn ghost' data-action='edit' data-id='" + u.id + "'>Edit</button> "
      + "  <button class='btn danger' data-action='del' data-id='" + u.id + "'>Delete</button>"
      + "</td>";

    tableBody.appendChild(tr);
  }
}

function loadUsers(q) {
  var url = "../api/users.php";
  if (q && q !== "") {
    url = url + "?q=" + encodeURIComponent(q);
  }

  fetch(url)
    .then(function(res){ return res.json(); })
    .then(function(data){
      usersCache = data;
      renderTable(data);
    });
}

function openAdd() {
  document.querySelector("#modalTitle").textContent = "Add user";
  document.querySelector("#userId").value = "";

  for (var i = 0; i < fields.length; i++) {
    if (fields[i] === "status") {
      setVal("status", "active");
    } else {
      setVal(fields[i], "");
    }
  }

  formMsg.textContent = "";
  modal.showModal();
}

function openEdit(id) {
  var u = null;

  for (var i = 0; i < usersCache.length; i++) {
    if (String(usersCache[i].id) === String(id)) {
      u = usersCache[i];
    }
  }

  if (u === null) {
    return;
  }

  document.querySelector("#modalTitle").textContent = "Edit user";
  document.querySelector("#userId").value = u.id;

  for (var j = 0; j < fields.length; j++) {
    if (fields[j] === "password") {
      setVal("password", "");
    } else {
      setVal(fields[j], u[fields[j]]);
    }
  }

  formMsg.textContent = "";
  modal.showModal();
}

function saveUser() {
  var id = document.querySelector("#userId").value;

  var payload = {};
  if (id && id !== "") {
    payload.action = "update";
    payload.id = Number(id);
  } else {
    payload.action = "create";
  }

  for (var i = 0; i < fields.length; i++) {
    payload[fields[i]] = getVal(fields[i]);
  }


  fetch("../api/users.php", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-Token": csrf },
    body: JSON.stringify(payload)
  })
  .then(function(res){
    return res.text().then(function(text){
      return { ok: res.ok, text: text };
    });
  })
.then(function(r){

  if (r.ok) {
    modal.close();
    loadUsers(search.value.trim());
  } else {
    formMsg.textContent = r.text;
  }
});
}

function deleteUser(id) {
  if (!confirm("Delete this user?")) {
    return;
  }

  fetch("../api/users.php", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-Token": csrf },
    body: JSON.stringify({ action: "delete", id: Number(id) })
  })
  .then(function(res){ return res.json(); })
  .then(function(){
    loadUsers(search.value.trim());
  });
}

btnAdd.addEventListener("click", function(){
  openAdd();
});

search.addEventListener("input", function(){
  loadUsers(search.value.trim());
});

tableBody.addEventListener("click", function(e){
  var btn = e.target.closest("button");
  if (!btn) return;

  var action = btn.dataset.action;
  var id = btn.dataset.id;

  if (action === "edit") {
    openEdit(id);
  } else if (action === "del") {
    deleteUser(id);
  } else {

  }
});

form.addEventListener("submit", function(e){
  e.preventDefault();
  saveUser();
});


document.querySelector("#pwdForm").addEventListener("submit", function(e){
  e.preventDefault();

  var fd = new FormData(e.target);
  fd.append("csrf", csrf);

  fetch("../api/password.php", { method:"POST", body: fd })
    .then(function(res){ return res.text().then(function(t){ return { ok: res.ok, text: t }; }); })
    .then(function(r){
      var msg = document.querySelector("#pwdMsg");
      if (r.ok) {
        msg.textContent = "Password updated.";
        e.target.reset();
      } else {
        msg.textContent = r.text;
      }
    });
});

loadUsers("");
