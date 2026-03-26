<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>JS Lab: Interactive JavaScript Masterclass | 3MTT Learning</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', 'Poppins', system-ui, -apple-system, 'Inter', sans-serif;
      background: linear-gradient(145deg, #f5f7fc 0%, #eef2f6 100%);
      color: #1a2c3e;
      padding: 1.5rem;
    }

    /* app container */
    .app-container {
      max-width: 1400px;
      margin: 0 auto;
    }

    /* header */
    .hero {
      text-align: center;
      margin-bottom: 2rem;
    }

    .hero h1 {
      font-size: 2.2rem;
      background: linear-gradient(135deg, #1F2B3D, #2C3E66);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }

    .hero p {
      color: #2c5282;
      font-weight: 500;
    }

    /* slide navigation chips */
    .slide-nav {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
      justify-content: center;
      margin-bottom: 2rem;
      padding: 0.5rem;
    }

    .slide-btn {
      background: white;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 100px;
      font-weight: 600;
      font-size: 0.85rem;
      color: #2d3748;
      cursor: pointer;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      transition: all 0.2s ease;
      border: 1px solid #cbd5e0;
    }

    .slide-btn.active {
      background: #2c3e66;
      color: white;
      border-color: #2c3e66;
      box-shadow: 0 8px 18px rgba(44,62,102,0.2);
    }

    .slide-btn:hover:not(.active) {
      background: #e2e8f0;
      transform: translateY(-2px);
    }

    /* main card */
    .demo-panel {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(2px);
      border-radius: 2rem;
      box-shadow: 0 25px 45px -12px rgba(0,0,0,0.2);
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.6);
    }

    .slide-header {
      background: #1f2b3d;
      padding: 1.2rem 2rem;
    }

    .slide-header h2 {
      color: white;
      font-size: 1.8rem;
      font-weight: 700;
      letter-spacing: -0.3px;
    }

    /* step-by-step zone */
    .step-zone {
      padding: 1.8rem 2rem;
      border-bottom: 1px solid #e2edf2;
      background: #ffffffd9;
    }

    .step-title {
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.7rem;
    }

    .step-list {
      background: #f8fafc;
      border-radius: 1.2rem;
      padding: 1.2rem;
      margin-bottom: 1.5rem;
      border-left: 5px solid #2c3e66;
    }

    .step-item {
      background: white;
      margin: 0.8rem 0;
      padding: 0.9rem 1.2rem;
      border-radius: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      transition: all 0.2s;
      border: 1px solid #e9edf2;
    }

    .step-num {
      width: 32px;
      height: 32px;
      background: #2c3e66;
      color: white;
      border-radius: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    .step-text {
      flex: 1;
      font-weight: 500;
      font-size: 1rem;
    }

    .next-btn {
      background: #2c3e66;
      color: white;
      border: none;
      padding: 0.8rem 1.8rem;
      border-radius: 60px;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.2s;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .next-btn:hover {
      background: #1e2a48;
      transform: scale(1.02);
    }

    .reset-steps {
      background: #edf2f7;
      margin-left: 1rem;
      color: #2d3748;
    }

    /* example block */
    .example-box {
      background: #f1f5f9;
      margin: 1.5rem 2rem;
      border-radius: 1.5rem;
      padding: 1.3rem 1.8rem;
      border: 1px solid #cbd5e1;
    }

    .example-title {
      font-weight: 800;
      font-size: 1.2rem;
      margin-bottom: 0.8rem;
      color: #0f3b5c;
    }

    pre {
      background: #1e293b;
      color: #bbf0ff;
      padding: 1rem;
      border-radius: 1rem;
      overflow-x: auto;
      font-family: 'Fira Code', monospace;
      font-size: 0.9rem;
    }

    .output-demo {
      background: #eef2ff;
      padding: 0.8rem;
      border-radius: 1rem;
      margin-top: 0.8rem;
      font-family: monospace;
      font-weight: 500;
    }

    /* practice room */
    .practice-room {
      margin: 2rem;
      background: #ffffffea;
      border-radius: 1.5rem;
      padding: 1.5rem;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      border: 1px solid #cbd5e6;
    }

    .practice-header {
      display: flex;
      gap: 0.8rem;
      align-items: center;
      font-size: 1.3rem;
      font-weight: 800;
      margin-bottom: 1rem;
    }

    .practice-tasks {
      background: #f9f9ff;
      padding: 1rem;
      border-radius: 1rem;
      margin: 1rem 0;
    }

    .task-item {
      margin: 0.8rem 0;
      padding: 0.5rem;
      background: white;
      border-radius: 0.8rem;
    }

    textarea {
      width: 100%;
      font-family: 'Fira Code', monospace;
      background: #0f172a;
      color: #e2e8f0;
      padding: 1rem;
      border-radius: 1rem;
      border: none;
      font-size: 0.9rem;
      margin: 0.8rem 0;
    }

    .run-code-btn {
      background: #10b981;
      color: white;
      border: none;
      padding: 0.6rem 1.5rem;
      border-radius: 40px;
      font-weight: bold;
      cursor: pointer;
      margin-right: 0.8rem;
    }

    .feedback {
      margin-top: 1rem;
      padding: 0.8rem;
      border-radius: 1rem;
      font-weight: 500;
    }

    .success-feedback {
      background: #d1fae5;
      color: #065f46;
    }

    .error-feedback {
      background: #fee2e2;
      color: #991b1b;
    }

    hr {
      margin: 0.5rem 0;
    }

    @media (max-width: 760px) {
      body { padding: 0.8rem; }
      .step-item { flex-wrap: wrap; }
      .slide-btn { padding: 0.4rem 0.9rem; font-size: 0.7rem; }
    }
  </style>
</head>
<body>
<div class="app-container">
  <div class="hero">
    <h1>⚡ JavaScript Interactive Lab</h1>
    <p>📘 step‑by‑step demos + hands‑on practice room | 3MTT Web Dev</p>
  </div>

  <!-- slide navigation (dynamic) -->
  <div id="slideNavContainer" class="slide-nav"></div>

  <!-- main content panel -->
  <div class="demo-panel">
    <div class="slide-header">
      <h2 id="slideHeading">JavaScript Variables</h2>
    </div>

    <!-- step zone -->
    <div class="step-zone">
      <div class="step-title">🎬 Guided Demonstration</div>
      <div id="stepsListContainer" class="step-list">
        <!-- steps appear dynamically -->
      </div>
      <div>
        <button id="nextStepBtn" class="next-btn">➡️ Next Step</button>
        <button id="resetStepsBtn" class="next-btn reset-steps">⟳ Reset Steps</button>
      </div>
    </div>

    <!-- Example area -->
    <div id="exampleArea" class="example-box">
      <!-- example content injected -->
    </div>

    <!-- PRACTICE ROOM (interactive) -->
    <div id="practiceRoom" class="practice-room">
      <!-- practice content generated per slide -->
    </div>
  </div>
</div>

<script>
  // --------------------------------------------------------------
  // SLIDES DATA (each slide: heading, steps array, example, practiceConfig)
  // contains validation & practice tasks for "do the exact thing"
  // --------------------------------------------------------------
  const slidesData = [
    { id: "variables", heading: "📦 Variables & Data Types", steps: [
        "Step 1: Declare a variable using `let` (or `const` for constants).",
        "Step 2: Assign a value: string, number, or boolean.",
        "Step 3: Use `console.log()` to output the variable value."
      ],
      exampleCode: `let studentName = "Amara";
let age = 22;
console.log(studentName);
console.log(age);`,
      exampleOutput: "Amara\n22",
      practicePrompt: "✨ YOUR TURN: Create a variable named 'favoriteLanguage' (string) and assign it 'JavaScript'. Then display it using console.log. Write the code below and click RUN.",
      validatePractice: (code) => {
        let captured = [];
        const originalLog = console.log;
        let logs = [];
        console.log = (...args) => { logs.push(args.join(' ')); captured.push(...args); };
        let success = false, errorMsg = "";
        try {
          const fn = new Function(code);
          fn();
          const hasVar = /favoriteLanguage\s*=\s*["']JavaScript["']/.test(code) || /let\s+favoriteLanguage\s*=\s*["']JavaScript["']/.test(code) || /const\s+favoriteLanguage\s*=\s*["']JavaScript["']/.test(code) || /var\s+favoriteLanguage\s*=\s*["']JavaScript["']/.test(code);
          const containsJS = logs.some(log => log.includes("JavaScript"));
          if (hasVar && containsJS) success = true;
          else if (!hasVar) errorMsg = "❌ favoriteLanguage variable not set to 'JavaScript' (check spelling).";
          else if (!containsJS) errorMsg = "❌ Didn't print 'JavaScript' using console.log.";
          else success = true;
        } catch(e) { errorMsg = "Syntax error: " + e.message; success = false; }
        finally { console.log = originalLog; }
        return { success, message: success ? "✅ Perfect! You declared favoriteLanguage and printed it!" : errorMsg };
      }
    },
    { id: "operators", heading: "🧮 Math Operators", steps: [
        "Step 1: Use addition (+) to combine numbers or strings.",
        "Step 2: Use multiplication (*) or modulus (%) for calculations.",
        "Step 3: Combine operators in an expression and log result."
      ],
      exampleCode: `let total = 15 + 7;
let remainder = 20 % 3;
console.log("Total:", total, "Remainder:", remainder);`,
      exampleOutput: "Total: 22 Remainder: 2",
      practicePrompt: "🔢 Write code that calculates: (12 * 4) + (18 / 3). Store result in variable 'calcResult' and print it.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          const fn = new Function(code);
          fn();
          let hasCalc = /calcResult\s*=\s*.*12\s*\*\s*4\s*\+\s*18\s*\/\s*3/.test(code) || /calcResult\s*=\s*\(12\s*\*\s*4\)\s*\+\s*\(18\s*\/\s*3\)/.test(code);
          let correctVal = false;
          if (code.includes('calcResult')) {
            const checkFn = new Function(code + '; return calcResult;');
            const val = checkFn();
            if (val === 54) correctVal = true;
          }
          const printed = logs.some(l => l.includes('54'));
          if ((hasCalc || correctVal) && printed) return { success: true, message: "🎉 Correct! 12*4=48, 18/3=6, total 54." };
          else return { success: false, message: "⚠️ Make sure you declare 'calcResult', compute (12*4)+(18/3), and console.log it. Expected 54." };
        } catch(e) { return { success: false, message: "Error: " + e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "conditionals", heading: "🌦️ Conditionals (if / else)", steps: [
        "Step 1: Write an `if` statement with a boolean condition.",
        "Step 2: Add `else if` for extra cases.",
        "Step 3: Use `else` as fallback, then log messages."
      ],
      exampleCode: `let score = 85;
if (score >= 90) console.log("A grade");
else if (score >= 70) console.log("B grade");
else console.log("Needs improvement");`,
      exampleOutput: "B grade",
      practicePrompt: "📝 Write code that checks a variable `temperature`. If temperature > 30, log 'Hot day'; else if > 20 log 'Warm'; else log 'Cool'. Set temperature = 25 and test.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          const fn = new Function(code);
          fn();
          const hasTempCheck = /temperature\s*>\s*30/.test(code) && /else\s+if/.test(code);
          const printed = logs.some(l => l.includes('Warm') || l.includes('warm'));
          if (printed && hasTempCheck) return { success: true, message: "🌞 Great! Conditionals work! (temperature 25 → 'Warm')" };
          else return { success: false, message: "Make sure you define 'temperature=25', if/else if structure, and print correct message." };
        } catch(e) { return { success: false, message: "Syntax error: " + e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "loops", heading: "🔄 Loops (for loop)", steps: [
        "Step 1: Initialize a counter variable.",
        "Step 2: Set condition to continue loop.",
        "Step 3: Increment counter inside loop, repeat action."
      ],
      exampleCode: `for (let i = 1; i <= 3; i++) {
  console.log("Count: " + i);
}`,
      exampleOutput: "Count: 1\nCount: 2\nCount: 3",
      practicePrompt: "🔁 Write a 'for' loop that prints numbers from 5 to 8 (inclusive). Each line should say 'Number: X'.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code)();
          const numbers = logs.map(l => l.match(/\d+/)).filter(Boolean).map(m => parseInt(m[0]));
          const has5to8 = numbers.includes(5) && numbers.includes(6) && numbers.includes(7) && numbers.includes(8);
          if (has5to8 && logs.some(l => l.includes('Number'))) return { success: true, message: "🎯 Loop works! Printed 5,6,7,8 correctly." };
          else return { success: false, message: "Loop must iterate from 5 to 8 inclusive and print 'Number: X'." };
        } catch(e) { return { success: false, message: "Error: " + e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "factory", heading: "🏭 Factory Functions", steps: [
        "Step 1: Define a function that returns an object.",
        "Step 2: Pass parameters to customize properties.",
        "Step 3: Add methods inside returned object."
      ],
      exampleCode: `function createRobot(model) {
  return {
    model: model,
    beep: function() { console.log("Beep " + this.model); }
  };
}
let r2 = createRobot("R2D2");
r2.beep();`,
      exampleOutput: "Beep R2D2",
      practicePrompt: "🤖 Create a factory function 'makeBook' that takes title, author, returns object with properties and method 'info' that logs 'Title: ... by ...'.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          const fn = new Function(code + '; let testBook = makeBook("JS", "John"); testBook.info(); return testBook;');
          const obj = fn();
          const hasMethod = typeof obj.info === 'function';
          const logged = logs.some(l => l.includes('JS') && l.includes('John'));
          if (hasMethod && logged) return { success: true, message: "📚 Excellent! Factory function works perfectly." };
          else return { success: false, message: "Make sure makeBook returns object with info() method that logs using title/author." };
        } catch(e) { return { success: false, message: "Syntax/Reference error: " + e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "constructor", heading: "🏗️ Constructor Functions", steps: [
        "Step 1: Define function with capital name (blueprint).",
        "Step 2: Use `this` to assign properties.",
        "Step 3: Instantiate with `new` keyword."
      ],
      exampleCode: `function Student(name, grade) {
  this.name = name;
  this.grade = grade;
  this.show = function() { console.log(this.name + ":" + this.grade); };
}
let s1 = new Student("Amina", "A");
s1.show();`,
      exampleOutput: "Amina:A",
      practicePrompt: "🎓 Build constructor 'Movie' with title, year, and method 'play' that logs 'Now playing: title (year)'.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          const fullCode = code + '; let m = new Movie("Inception", 2010); m.play();';
          new Function(fullCode)();
          const correct = logs.some(l => l.includes('Inception') && l.includes('2010'));
          if (correct) return { success: true, message: "🎬 Constructor Movie works! Great job using 'new'." };
          else return { success: false, message: "Constructor must set title/year, method play logs correctly." };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "gettersetter", heading: "🛡️ Getters & Setters", steps: [
        "Step 1: Define object with internal property (e.g., _age).",
        "Step 2: Create `get` method to return value.",
        "Step 3: Create `set` method to add validation."
      ],
      exampleCode: `const user = {
  _score: 0,
  get score() { return this._score; },
  set score(val) { if(val>=0) this._score = val; }
};
user.score = 95;
console.log(user.score);`,
      exampleOutput: "95",
      practicePrompt: "🔒 Create person object with get/set for 'energy'. Setter should not accept negative values. Initialize _energy = 50, set to 80, then log energy.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code)();
          const valid = logs.some(l => l.includes('80'));
          const hasSetGuard = /set\s+energy\s*\(\s*val\s*\)\s*\{\s*if\s*\(\s*val\s*>\s*=\s*0/.test(code) || /if\s*\(.*>=0\)/.test(code);
          if (valid && (hasSetGuard || code.includes('_energy'))) return { success: true, message: "⚡ Perfect! Getter/Setter with validation applied." };
          else return { success: false, message: "Ensure getter/setter, setter blocks negative, and final energy is 80." };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "valref", heading: "📄 Value vs Reference", steps: [
        "Step 1: Copy primitive value (independent).",
        "Step 2: Copy object reference (shared).",
        "Step 3: Observe changes."
      ],
      exampleCode: `let a = 10;
let b = a;
b = 20;
console.log(a); // 10
let obj1 = {val:5};
let obj2 = obj1;
obj2.val = 99;
console.log(obj1.val); // 99`,
      exampleOutput: "10\n99",
      practicePrompt: "🔁 Write code: create primitive `x=7`, copy to `y`, change `y` to 9 and log x. Then create object `car={brand:'Toyota'}`, copy to `car2`, modify car2.brand to 'Honda', log car.brand.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code)();
          const xLog = logs[0] === '7' || logs.some(l => l === '7');
          const brandLog = logs.some(l => l === 'Honda');
          if (xLog && brandLog) return { success: true, message: "✅ Perfect! Primitives copy independent, objects share reference." };
          else return { success: false, message: "Make sure you show x stays 7, and car.brand becomes Honda due to reference." };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "cloning", heading: "🧬 Cloning Objects", steps: [
        "Step 1: Use spread operator { ...original }.",
        "Step 2: Modify clone without affecting original.",
        "Step 3: Verify original unchanged."
      ],
      exampleCode: `let user = {name: "Zara", age: 28};
let clone = {...user};
clone.age = 32;
console.log(user.age); // 28`,
      exampleOutput: "28",
      practicePrompt: "📋 Clone object `original = {city:'Lagos', pop:15}` using spread, modify clone's population to 20, then log original.pop (should stay 15).",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code)();
          const still15 = logs.some(l => l === '15' || l.includes('15'));
          if (still15 && code.includes('...original')) return { success: true, message: "🎉 Cloning worked! Original unaffected." };
          else return { success: false, message: "Use spread operator to clone, modify clone, then console.log original.pop" };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "thisKeyword", heading: "🗣️ The 'this' Keyword", steps: [
        "Step 1: Create object with method using `this`.",
        "Step 2: Call method from object context.",
        "Step 3: `this` refers to the calling object."
      ],
      exampleCode: `const speaker = {
  name: "Amara",
  talk: function() { console.log("Hi, I'm " + this.name); }
};
speaker.talk();`,
      exampleOutput: "Hi, I'm Amara",
      practicePrompt: "💬 Create object 'teacher' with name 'Mr. Bayo' and method 'introduce' that uses 'this' to log 'Hello, I am Mr. Bayo'.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code + '; teacher.introduce();')();
          const correct = logs.some(l => l.includes('Mr. Bayo'));
          if (correct && code.includes('this.name')) return { success: true, message: "Great! 'this' refers to teacher object." };
          else return { success: false, message: "Define teacher object with introduce method using this.name." };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    },
    { id: "templatelit", heading: "✨ Template Literals", steps: [
        "Step 1: Use backticks ` instead of quotes.",
        "Step 2: Embed variables with ${}.",
        "Step 3: Multi-line strings easily."
      ],
      exampleCode: `let lang = "JavaScript";
let year = 2025;
console.log(\`Learning \${lang} in \${year} is fun!\`);`,
      exampleOutput: "Learning JavaScript in 2025 is fun!",
      practicePrompt: "🖌️ Create variables 'framework' = 'React' and 'stars' = 5. Use template literal to log: 'I love React with 5 stars ⭐'.",
      validatePractice: (code) => {
        let logs = [];
        const orig = console.log;
        console.log = (...args) => logs.push(args.join(' '));
        try {
          new Function(code)();
          const match = logs.some(l => l.includes('React') && l.includes('5'));
          if (match && /`[^`]*\$\{/.test(code)) return { success: true, message: "🎨 Template literals correctly used!" };
          else return { success: false, message: "Use backticks and ${framework} ${stars}." };
        } catch(e) { return { success: false, message: e.message }; }
        finally { console.log = orig; }
      }
    }
  ];

  // -------- UI state ----------
  let currentSlideIdx = 0;
  let currentStepIndex = 0;        // how many steps revealed
  let stepItemsContainer = document.getElementById("stepsListContainer");
  let headingEl = document.getElementById("slideHeading");
  let exampleArea = document.getElementById("exampleArea");
  let practiceRoom = document.getElementById("practiceRoom");
  const nextBtn = document.getElementById("nextStepBtn");
  const resetStepsBtn = document.getElementById("resetStepsBtn");

  function renderSlideNavigation() {
    const nav = document.getElementById("slideNavContainer");
    nav.innerHTML = "";
    slidesData.forEach((slide, idx) => {
      const btn = document.createElement("button");
      btn.textContent = slide.heading.split(" ")[0] + " " + (slide.heading.split(" ")[1] || "");
      btn.classList.add("slide-btn");
      if (idx === currentSlideIdx) btn.classList.add("active");
      btn.addEventListener("click", () => {
        currentSlideIdx = idx;
        currentStepIndex = 0;
        renderCurrentSlide();
        renderSlideNavigation();
      });
      nav.appendChild(btn);
    });
  }

  function renderSteps() {
    const slide = slidesData[currentSlideIdx];
    stepItemsContainer.innerHTML = "";
    for (let i = 0; i < currentStepIndex; i++) {
      const stepDiv = document.createElement("div");
      stepDiv.className = "step-item";
      stepDiv.innerHTML = `<div class="step-num">${i+1}</div><div class="step-text">${slide.steps[i]}</div>`;
      stepItemsContainer.appendChild(stepDiv);
    }
    if (currentStepIndex === 0) {
      const placeholder = document.createElement("div");
      placeholder.style.padding = "1rem";
      placeholder.style.color = "#5a6e85";
      placeholder.innerText = "⚡ Press 'Next Step' to start the guided demonstration.";
      stepItemsContainer.appendChild(placeholder);
    }
  }

  function renderExampleAndPractice() {
    const slide = slidesData[currentSlideIdx];
    // example after all steps revealed, we show it automatically if all steps done?
    if (currentStepIndex >= slide.steps.length) {
      exampleArea.innerHTML = `
        <div class="example-title">📘 Clear Example</div>
        <pre><code>${escapeHtml(slide.exampleCode)}</code></pre>
        <div class="output-demo">💻 Output:<br>${slide.exampleOutput.replace(/\n/g,'<br>')}</div>
      `;
    } else {
      exampleArea.innerHTML = `<div class="example-title">🔒 Example will appear after completing all steps.</div>`;
    }

    // Practice room always visible (interactive)
    practiceRoom.innerHTML = `
      <div class="practice-header"><span>🧪 PRACTICE ROOM</span><span>✍️ do exactly what you watched</span></div>
      <div class="practice-tasks">
        <div>${slide.practicePrompt}</div>
        <textarea id="practiceCodeArea" rows="6" placeholder="Write your JavaScript code here..."></textarea>
        <button id="runPracticeBtn" class="run-code-btn">▶ Run & Check</button>
        <div id="practiceFeedback" class="feedback"></div>
      </div>
    `;
    const runBtn = document.getElementById("runPracticeBtn");
    if (runBtn) {
      runBtn.addEventListener("click", () => {
        const code = document.getElementById("practiceCodeArea").value;
        const result = slide.validatePractice(code);
        const fbDiv = document.getElementById("practiceFeedback");
        fbDiv.innerHTML = result.message;
        fbDiv.className = `feedback ${result.success ? 'success-feedback' : 'error-feedback'}`;
      });
    }
  }

  function escapeHtml(str) { return str.replace(/[&<>]/g, function(m){if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }

  function renderCurrentSlide() {
    const slide = slidesData[currentSlideIdx];
    headingEl.innerText = slide.heading;
    renderSteps();
    renderExampleAndPractice();
  }

  function nextStep() {
    const slide = slidesData[currentSlideIdx];
    if (currentStepIndex < slide.steps.length) {
      currentStepIndex++;
      renderSteps();
      renderExampleAndPractice();
    } else {
      // already completed steps
      alert("🎉 All steps completed! Try the practice room below 👇");
    }
  }

  function resetSteps() {
    currentStepIndex = 0;
    renderSteps();
    renderExampleAndPractice();
  }

  nextBtn.addEventListener("click", nextStep);
  resetStepsBtn.addEventListener("click", resetSteps);
  renderSlideNavigation();
  renderCurrentSlide();
</script>
</body>
</html>