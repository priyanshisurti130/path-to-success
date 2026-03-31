// CITY LIST (India – expandable)
const cities = [
 "Surat","Ahmedabad","Mumbai","Delhi","Pune",
 "Jaipur","Rajkot","Vadodara","Bangalore","Chennai"
];

const citySelect = document.getElementById("city");
cities.forEach(c => {
  citySelect.innerHTML += `<option value="${c}">${c}</option>`;
});

// CAREER DATA
const careerData = {
  Surat: {
    science: {
      schools: ["Gajera Vidyabhavan","Divine Child","Ryan International"],
      tuitions: ["Allen","Aakash"],
      institutes: ["PACE","Career Point"]
    },
    commerce: {
      schools: ["Metas","Swaminarayan"],
      tuitions: ["Unique Classes","Genius Academy"],
      institutes: ["Commerce Hub"]
    },
    arts: {
      schools: ["Sarvajanik","Govt Arts"],
      institutes: ["Creative Design Academy"]
    },
    withoutGraduation: [
      "Polytechnic Diploma",
      "ITI Institutes",
      "Skill Courses"
    ]
  },

  Ahmedabad: {
    science: {
      schools: ["Udgam","Zebar"],
      tuitions: ["Allen","FIITJEE"],
      institutes: ["Resonance"]
    }
  }
};

function showResult() {
  const city = document.getElementById("city").value;
  const stream = document.getElementById("stream").value;

  if (!careerData[city] || !careerData[city][stream]) {
    alert("Data not available yet");
    return;
  }

  const d = careerData[city][stream];

  let html = `
  <h3>Best Schools</h3>
  <ul>${(d.schools||[]).map(s=>`<li>${s}</li>`).join("")}</ul>

  <h3>Best Tuitions</h3>
  <ul>${(d.tuitions||[]).map(t=>`<li>${t}</li>`).join("")}</ul>

  <h3>Best Institutes</h3>
  <ul>${(d.institutes||[]).map(i=>`<li>${i}</li>`).join("")}</ul>

  <h3>Other Options</h3>
  <ul>
    <li>Diploma</li>
    <li>Skill Based Courses</li>
    <li>Govt Jobs Preparation</li>
    <li>Sports & Creative Fields</li>
    <li>Abroad Options</li>
  </ul>
  `;

  document.getElementById("resTitle").innerText =
    stream.toUpperCase()+" Stream - "+city;

  document.getElementById("resContent").innerHTML = html;
  document.getElementById("resultBox").style.display="block";
}