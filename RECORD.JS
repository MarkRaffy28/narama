const rows = document.querySelectorAll("table tr");
const cells = document.querySelectorAll("table td");

cells.forEach((cell) => {
  let department = "";
  switch(cell.textContent) {
    case 'High School': department = "LHS"; break;
    case 'BSED': department = "CTE" ; break;
    case 'BEED': department = "CTE" ; break;
    case 'BTLED': department = "CTE" ; break;
    case 'BSABE': department = "CAFED" ; break;
    case 'BSA': department = "CAFED" ; break;
    case 'BS Forestry': department = "CAFED" ; break;
    case 'BSDC': department = "CAFED" ; break;
    case 'BSIT': department = "CCS" ; break;
    case 'BSIS': department = "CCS" ; break;
    case 'BSHM': department = "CBME" ; break;
    case 'VET. MED': department = "CAFED" ; break;
    case 'AGRO-FORESTRY': department = "CAFED" ; break;
    case 'EdD Educational Management': department = "" ; break;
    case 'PhD English Language Education': department = "" ; break;
    case 'PhD Agronomy': department = "" ; break;
    case 'PhD Technology_Education Management': department = "" ; break;
    case 'MS Education': department = "" ; break;
    case 'MA Education': department = "" ; break;
    case 'MS Agriculture': department = "" ; break;
  }

  console.log(cell.textContent);
  console.log(department);
  
  switch(department) {
    case 'CCS': 
      cell.parentElement.style.backgroundColor = "rgba(160, 32, 240, 0.65)";
      cell.parentElement.style.color = "black";
      break;
    case 'CBME':
      cell.parentElement.style.backgroundColor = "rgba(255, 255, 0, 0.65)";
      cell.parentElement.style.color = "black";
      break;
    case 'CAFED':
      cell.parentElement.style.backgroundColor = "rgba(50, 205, 50, 0.75)";
      cell.parentElement.style.color = "black";
      break;
    case 'LHS':
      cell.parentElement.style.backgroundColor = "rgba(255, 0, 0, 0.65)";
      cell.parentElement.style.color = "white";
      break;
    case 'CTE':
      cell.parentElement.style.backgroundColor = "rgba(0, 0, 255, 0.65)";
      cell.parentElement.style.color = "white";
      break;
  }
});

const form = document.querySelector("form");

form.addEventListener("submit", (event) => {
  if (!form.checkValidity()) {
    event.preventDefault();
  }

  form.classList.add("was-validated");
});

//Show / Hide Password
const forms = document.querySelector('form');
forms.addEventListener("submit", event => {
  if (!forms.checkValidity()) {
    event.preventDefault();
  }
  
  forms.classList.add("was-validated");
});

let togglePassword = document.querySelector('.eye')
let passwordInput = document.getElementById('password') 

togglePassword.addEventListener('click', () => {
    let type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password'
    passwordInput.setAttribute('type', type)
    
    togglePassword.classList.toggle('bi-eye')
    togglePassword.classList.toggle('bi-eye-slash')      
});
    