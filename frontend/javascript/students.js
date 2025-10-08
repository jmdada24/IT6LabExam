async function loadCourseOptions() {
  const sel = document.getElementById('student-course');
  const res = await apiGet(API.courses);
  if (!res.ok) return;
  sel.innerHTML = '<option value="">(Unassigned)</option>';
  res.data.forEach(c => {
    const opt = document.createElement('option');
    opt.value = c.id;
    opt.textContent = `${c.code} — ${c.name}`;
    sel.appendChild(opt);
  });
}

async function loadStudents() {
  const table = document.querySelector('#students-table tbody');
  table.innerHTML = '';
  const res = await apiGet(API.students);
  if (!res.ok) return;
  res.data.forEach(s => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${s.id}</td>
      <td><strong>${s.last_name}, ${s.first_name}</strong><div class="row-muted">${s.email}</div></td>
      <td>${s.course_code ? `${s.course_code} — ${s.course_name}` : '<span class="row-muted">Not enrolled</span>'}</td>
      <td class="actions">
        <button class="ok" data-edit="${s.id}">Edit</button>
        <button class="danger" data-del="${s.id}">Delete</button>
      </td>`;
    table.appendChild(tr);
  });
}

async function submitStudent(e) {
  e.preventDefault();
  const id = document.getElementById('student-id').value;
  const payload = {
    first_name: document.getElementById('student-fn').value.trim(),
    last_name: document.getElementById('student-ln').value.trim(),
    email: document.getElementById('student-email').value.trim(),
    course_id: document.getElementById('student-course').value
  };
  
  const res = id
    ? await apiPut(`${API.students}?id=${id}`, payload)
    : await apiPost(API.students, payload);

  if (!res.ok) {
    showToast('Error', res.error || 'Failed to save student', 'error');
    return;
  }
  
  showToast(id ? 'Student Updated' : 'Student Added', `${payload.first_name} ${payload.last_name} saved successfully`, 'success');
  
  // Reset form and reload table
  clearStudentForm();
  await loadStudents();
}

function clearStudentForm() {
  document.getElementById('student-id').value = '';
  document.getElementById('student-fn').value = '';
  document.getElementById('student-ln').value = '';
  document.getElementById('student-email').value = '';
  document.getElementById('student-course').value = '';
  const btn = document.getElementById('btn-student-save');
  if (btn) btn.textContent = 'Save Student';
}

function studentsTableClick(e) {
  if (e.target.dataset.edit) {
    const id = e.target.dataset.edit;
    apiGet(`${API.students}?id=${id}`).then(res => {
      if (!res.ok) {
        showToast('Error', 'Failed to load student', 'error');
        return;
      }
      const s = res.data;
      document.getElementById('student-id').value = s.id;
      document.getElementById('student-fn').value = s.first_name;
      document.getElementById('student-ln').value = s.last_name;
      document.getElementById('student-email').value = s.email;
      document.getElementById('student-course').value = s.course_id ?? '';
      const btn = document.getElementById('btn-student-save');
      if (btn) btn.textContent = 'Update Student';
      showToast('Edit Mode', 'Editing student details', 'info');
    });
  }
  if (e.target.dataset.del) {
    const id = e.target.dataset.del;
    showConfirmModal(
      'Delete Student?',
      'This action cannot be undone. The student will be permanently removed from the system.',
      async () => {
        const res = await apiDelete(`${API.students}?id=${id}`);
        if (!res.ok) {
          showToast('Error', 'Failed to delete student', 'error');
          return;
        }
        showToast('Student Deleted', 'Student removed successfully', 'success');
        await loadStudents();
      }
    );
  }
}

window.loadCourseOptions = loadCourseOptions;
window.loadStudents = loadStudents;
window.submitStudent = submitStudent;
window.clearStudentForm = clearStudentForm;
window.studentsTableClick = studentsTableClick;