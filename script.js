document.addEventListener('DOMContentLoaded', () => {

const tabLogin=document.getElementById('tabLogin'),
tabRegister=document.getElementById('tabRegister'),
loginForm=document.getElementById('loginForm'),
registerForm=document.getElementById('registerForm'),
loginBtn=document.getElementById('loginBtn'),
registerBtn=document.getElementById('registerBtn'),
trackerPage=document.getElementById('trackerPage'),
trackerUser=document.getElementById('currentUser'),
markBtn=document.getElementById('markBtn'),
statusSelect=document.getElementById('status'),
attendanceTable=document.getElementById('attendanceTable'),
logoutBtn=document.getElementById('logoutBtn'),
goToAdminLogin=document.getElementById('goToAdminLogin'),
adminLoginPage=document.getElementById('adminLoginPage'),
adminUsernameInput=document.getElementById('adminUsername'),
adminPasswordInput=document.getElementById('adminPassword'),
adminLoginBtn=document.getElementById('adminLoginBtn'),
backToUserLogin=document.getElementById('backToUserLogin'),
adminPage=document.getElementById('adminPage'),
adminTable=document.getElementById('adminTable'),
adminLogout=document.getElementById('adminLogout'),
attendanceUserSelect=document.getElementById('attendanceUser'),
attendanceDateInput=document.getElementById('attendanceDate'),
attendanceStatusSelect=document.getElementById('attendanceStatus'),
setAttendanceBtn=document.getElementById('setAttendanceBtn'),
popup=document.getElementById('popup'),
editPopup=document.getElementById('editPopup'),
editPopupText=document.getElementById('editPopupText'),
approveBtn=editPopup.querySelector('.approve-btn'),
unapproveBtn=editPopup.querySelector('.unapprove-btn'),
changeDateBtn=editPopup.querySelector('.change-date-btn'),
cancelBtn=editPopup.querySelector('.cancel-btn'),
summaryDateFilter=document.getElementById('summaryDateFilter'),
attendanceSummaryPage=document.getElementById('attendanceSummaryPage'),
summaryTable=document.getElementById('summaryTable'),
viewCountBtn=document.getElementById('viewCountBtn'),
backToAdminBtn=document.getElementById('backToAdminBtn'),
deleteConfirmPopup=document.getElementById('deleteConfirmPopup'),
confirmDeleteBtn=document.getElementById('confirmDeleteBtn'),
cancelDeleteBtn=document.getElementById('cancelDeleteBtn');

let users=JSON.parse(localStorage.getItem('users'))||{};
let attendance=JSON.parse(localStorage.getItem('attendance'))||{};
let pendingDelete={user:null,date:null};

let currentPage = 1;
const recordsPerPage = 3;
let adminRecords = [];

// helper: date local
function getLocalDate(){
  const d=new Date();
  d.setMinutes(d.getMinutes()-d.getTimezoneOffset());
  return d.toISOString().split('T')[0];
}
attendanceDateInput.value=getLocalDate();

// helper: popup
function showPopup(msg){
  popup.textContent=msg;
  popup.classList.remove('hidden');
  popup.style.opacity='1';
  popup.style.top='50%';
  popup.style.left='50%';
  popup.style.transform='translate(-50%,-50%)';
  setTimeout(()=>{
    popup.style.opacity='0';
    setTimeout(()=>popup.classList.add('hidden'),400)
  },1800);
}

function saveAll(){
  localStorage.setItem('users',JSON.stringify(users));
  localStorage.setItem('attendance',JSON.stringify(attendance));
}

// Tabs
tabLogin.onclick=()=>{
  tabLogin.classList.add('active');
  tabRegister.classList.remove('active');
  loginForm.classList.remove('hidden');
  registerForm.classList.add('hidden');
};
tabRegister.onclick=()=>{
  tabRegister.classList.add('active');
  tabLogin.classList.remove('active');
  registerForm.classList.remove('hidden');
  loginForm.classList.add('hidden');
};

// Register
registerBtn.onclick=async ()=>{
  const u=document.getElementById('regUsername').value.trim();
  const p=document.getElementById('regPassword').value.trim();
  if(!u||!p)return showPopup('Please fill all fields!');
  registerBtn.disabled = true;

  try {
    const res = await fetch('register.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: `username=${encodeURIComponent(u)}&password=${encodeURIComponent(p)}`
    });
    const result = await res.text();
    if (result.trim() === 'success') {
      users[u] = p;
      saveAll();
      showPopup('Registration successful!');
      document.getElementById('regUsername').value='';
      document.getElementById('regPassword').value='';
      setTimeout(()=>tabLogin.click(),800);
    } else if (result.trim() === 'exists') {
      showPopup('Username already exists!');
    } else {
      showPopup('Registration failed!');
    }
  } catch (err) {
    console.error(err);
    showPopup('Server error.');
  } finally {
    registerBtn.disabled = false;
  }
};

// Login
loginBtn.onclick = async () => {
  const u = document.getElementById('loginUsername').value.trim();
  const p = document.getElementById('loginPassword').value.trim();
  if (!u || !p) return showPopup('Please fill all fields!');

  try {
    const res = await fetch('login.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: `username=${encodeURIComponent(u)}&password=${encodeURIComponent(p)}`
    });

    const result = await res.text();
    if (result.trim() === 'success') {
      localStorage.setItem('loggedInUser', u);
      document.getElementById('loginUsername').value='';
      document.getElementById('loginPassword').value='';
      showTracker();
    } else {
      showPopup('Invalid username or password!');
    }
  } catch (err) {
    console.error(err);
    showPopup('Server error.');
  }
};

registerForm.addEventListener('submit', e => {e.preventDefault();registerBtn.click();});
loginForm.addEventListener('submit', e => {e.preventDefault();loginBtn.click();});

// Tracker page
function showTracker(){
  document.getElementById('userPage').classList.add('hidden');
  trackerPage.classList.remove('hidden');
  trackerUser.textContent=localStorage.getItem('loggedInUser')||'';
  renderUserAttendance();
}

markBtn.onclick=()=>{
  const user=localStorage.getItem('loggedInUser');
  if(!user)return showPopup('No logged in user');
  const status=statusSelect.value;
  const today=getLocalDate();
  if(!status)return showPopup('Select a status!');
  if(!attendance[today])attendance[today]={};
  if(attendance[today][user])return showPopup('Already marked today!');
  attendance[today][user]={status,approved:false,onLeave:false,absent:false};
  saveAll();
  renderUserAttendance();
  showPopup('Marked! Waiting admin approval.');
  statusSelect.value='';
};

function renderUserAttendance(){
  const user=localStorage.getItem('loggedInUser');
  attendanceTable.innerHTML=`<tr><th>Date</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>`;
  Object.keys(attendance).sort().forEach(date=>{
    if(attendance[date]&&attendance[date][user]){
      const r=attendance[date][user];
      attendanceTable.innerHTML+=`<tr><td>${date}</td><td>${r.status}</td><td>${r.approved?'✅':'❌'}</td><td>${r.onLeave?'✅':''}</td><td>${r.absent?'✅':''}</td></tr>`;
    }
  });
}

logoutBtn.onclick=()=>{
  localStorage.removeItem('loggedInUser');
  trackerPage.classList.add('hidden');
  document.getElementById('userPage').classList.remove('hidden');
};

// Admin login
goToAdminLogin.onclick=()=>{
  document.getElementById('userPage').classList.add('hidden');
  adminLoginPage.classList.remove('hidden');
};
backToUserLogin.onclick=()=>{
  adminLoginPage.classList.add('hidden');
  document.getElementById('userPage').classList.remove('hidden');
};

adminLoginBtn.onclick=()=>{
  const u=adminUsernameInput.value.trim();
  const p=adminPasswordInput.value.trim();
  if(u==='admin'&&p==='admin123'){
    adminLoginPage.classList.add('hidden');
    adminPage.classList.remove('hidden');
    adminUsernameInput.value='';
    adminPasswordInput.value='';
    prepareAdminRecords();
    loadAdminTable();
    populateAttendanceUser();
  }else showPopup('Invalid admin credentials!');
};

adminLogout.onclick=()=>{
  adminPage.classList.add('hidden');
  adminLoginPage.classList.remove('hidden');
};

// prepare admin records
function prepareAdminRecords(){
  adminRecords=[];
  Object.keys(attendance).forEach(date=>{
    Object.keys(attendance[date]).forEach(user=>{
      adminRecords.push({user,date,...attendance[date][user]});
    });
  });
}

// load table
function loadAdminTable(){
  adminTable.innerHTML=`
  <tr>
    <th>Employee</th>
    <th>Status</th>
    <th>Date</th>
    <th>Approved</th>
    <th>On Leave</th>
    <th>Absent</th>
    <th>Action</th>
  </tr>`;
  const start=(currentPage-1)*recordsPerPage;
  const end=start+recordsPerPage;
  const pageRecords=adminRecords.slice(start,end);

  pageRecords.forEach(rec=>{
    const row=document.createElement('tr');
    row.innerHTML=`
      <td>${rec.user}</td>
      <td>${rec.status}</td>
      <td>${rec.date}</td>
      <td>${rec.approved?'✅':'❌'}</td>
      <td>${rec.onLeave?'✅':''}</td>
      <td>${rec.absent?'✅':''}</td>
      <td>
        <button class="approve-btn-table">Approve</button>
        <button class="edit-btn-table">Edit</button>
        <button class="delete-btn-table">Delete</button>
      </td>`;

    // approve
    row.querySelector('.approve-btn-table').onclick=()=>{
      attendance[rec.date][rec.user].approved=true;
      attendance[rec.date][rec.user].onLeave=false;
      attendance[rec.date][rec.user].absent=false;
      saveAll(); prepareAdminRecords(); loadAdminTable();
      showPopup('Marked as Present (Approved)!');
    };

    // edit
    row.querySelector('.edit-btn-table').onclick=()=>openEditPopup(rec.user,rec.date);

    // delete
    row.querySelector('.delete-btn-table').onclick=()=>{
      pendingDelete={user:rec.user,date:rec.date};
      deleteConfirmPopup.classList.remove('hidden');
    };

    adminTable.appendChild(row);
  });

  addPaginationControls();
}

// pagination
function addPaginationControls(){
  const existing=document.getElementById('paginationControls');
  if(existing)existing.remove();
  const totalPages=Math.ceil(adminRecords.length/recordsPerPage);
  if(totalPages<=1)return;

  const controls=document.createElement('div');
  controls.id='paginationControls';
  controls.style.display='flex';
  controls.style.justifyContent='flex-end';
  controls.style.gap='6px';
  controls.style.marginBottom='5px';

  const prevBtn=document.createElement('button');
  prevBtn.textContent='⟨ Prev';
  prevBtn.disabled=currentPage===1;
  prevBtn.onclick=()=>{currentPage--;loadAdminTable();};

  const nextBtn=document.createElement('button');
  nextBtn.textContent='Next ⟩';
  nextBtn.disabled=currentPage===totalPages;
  nextBtn.onclick=()=>{currentPage++;loadAdminTable();};

  const pageInfo=document.createElement('span');
  pageInfo.textContent=`${currentPage} of ${totalPages}`;

  controls.appendChild(prevBtn);
  controls.appendChild(pageInfo);
  controls.appendChild(nextBtn);

  adminTable.parentNode.insertBefore(controls,adminTable);
}

// delete confirm
confirmDeleteBtn.onclick=()=>{
  const {user,date}=pendingDelete;
  if(!user||!date)return;
  delete attendance[date][user];
  if(Object.keys(attendance[date]).length===0)delete attendance[date];
  saveAll(); prepareAdminRecords(); loadAdminTable();
  showPopup('Record deleted!');
  deleteConfirmPopup.classList.add('hidden');
};
cancelDeleteBtn.onclick=()=>{deleteConfirmPopup.classList.add('hidden');};

// populate users for admin dropdown
function populateAttendanceUser(){
  attendanceUserSelect.innerHTML='';
  Object.keys(users).forEach(u=>{
    const opt=document.createElement('option');
    opt.value=u;
    opt.textContent=u;
    attendanceUserSelect.appendChild(opt);
  });
}

// ===== SET ATTENDANCE BUTTON (ADMIN) =====
setAttendanceBtn.onclick=()=>{
  const user=attendanceUserSelect.value;
  const date=attendanceDateInput.value;
  const status=attendanceStatusSelect.value;
  if(!user||!date||!status)return showPopup('Please fill all fields!');
  if(!attendance[date])attendance[date]={};
  if(!attendance[date][user])attendance[date][user]={status:'',approved:false,onLeave:false,absent:false};

  // RULES:
  if(status==='Present'){
    attendance[date][user]={status:'Present',approved:true,onLeave:false,absent:false};
  }else if(status==='On Leave'){
    attendance[date][user]={status:'On Leave',approved:false,onLeave:true,absent:false};
  }else if(status==='Absent'){
    attendance[date][user]={status:'Absent',approved:false,onLeave:false,absent:true};
  }

  saveAll(); prepareAdminRecords(); loadAdminTable();
  showPopup(`${status} set for ${user} on ${date}`);
};

// Edit popup logic
let selectedUser=null, selectedDate=null;
function openEditPopup(user,date){
  selectedUser=user;
  selectedDate=date;
  editPopupText.textContent=`Editing ${user} - ${date}`;
  editPopup.classList.remove('hidden');
}

approveBtn.onclick=()=>{
  if(selectedUser&&selectedDate){
    attendance[selectedDate][selectedUser].approved=true;
    attendance[selectedDate][selectedUser].onLeave=false;
    attendance[selectedDate][selectedUser].absent=false;
    saveAll(); prepareAdminRecords(); loadAdminTable();
    showPopup('Approved successfully!');
    editPopup.classList.add('hidden');
  }
};

unapproveBtn.onclick=()=>{
  if(selectedUser&&selectedDate){
    attendance[selectedDate][selectedUser].approved=false;
    saveAll(); prepareAdminRecords(); loadAdminTable();
    showPopup('Unapproved successfully!');
    editPopup.classList.add('hidden');
  }
};

changeDateBtn.onclick=()=>{
  const newDate=prompt('Enter new date (YYYY-MM-DD):',selectedDate);
  if(newDate&&newDate!==selectedDate){
    if(!attendance[newDate])attendance[newDate]={};
    attendance[newDate][selectedUser]=attendance[selectedDate][selectedUser];
    delete attendance[selectedDate][selectedUser];
    saveAll(); prepareAdminRecords(); loadAdminTable();
    showPopup('Date changed successfully!');
    editPopup.classList.add('hidden');
  }
};

cancelBtn.onclick=()=>editPopup.classList.add('hidden');

// summary
viewCountBtn.onclick=()=>{
  adminPage.classList.add('hidden');
  attendanceSummaryPage.classList.remove('hidden');
  populateSummaryDates();
  renderSummary();
};
backToAdminBtn.onclick=()=>{
  attendanceSummaryPage.classList.add('hidden');
  adminPage.classList.remove('hidden');
};

function populateSummaryDates(){
  summaryDateFilter.innerHTML='';
  const dates=Object.keys(attendance).sort();
  dates.forEach(d=>{
    const opt=document.createElement('option');
    opt.value=d;
    opt.textContent=d;
    summaryDateFilter.appendChild(opt);
  });
}

summaryDateFilter.onchange=()=>renderSummary();

function renderSummary(){
  const selected=summaryDateFilter.value;
  summaryTable.innerHTML=`
  <tr><th>Name</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>`;
  if(!selected||!attendance[selected])return;
  Object.keys(attendance[selected]).forEach(user=>{
    const rec=attendance[selected][user];
    summaryTable.innerHTML+=`
      <tr>
        <td>${user}</td>
        <td>${rec.status}</td>
        <td>${rec.approved?'✅':'❌'}</td>
        <td>${rec.onLeave?'✅':''}</td>
        <td>${rec.absent?'✅':''}</td>
      </tr>`;
  });
}

if(localStorage.getItem('loggedInUser'))showTracker();

});


/// modal

document.addEventListener('DOMContentLoaded', () => {
  const aboutModal = document.getElementById('aboutUsModal');
  const closeAboutUs = document.getElementById('closeAboutUs');

  window.openAboutUs = function() {
    aboutModal.style.display = 'block';
  };

  closeAboutUs.onclick = () => {
    aboutModal.style.display = 'none';
  };

  window.onclick = (e) => {
    if (e.target === aboutModal) {
      aboutModal.style.display = 'none';
    }
  };
});