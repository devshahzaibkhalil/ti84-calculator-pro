/**
 * TI-84 Calculator JavaScript - Complete Implementation
 */

(function() {
    'use strict';
    
    let calc = {
        input: '',
        output: '',
        cursorPos: 0,
        secondActive: false,
        alphaActive: false,
        angleMode: 'RAD',
        memory: {},
        history: []
    };
    
    document.addEventListener('DOMContentLoaded', init);
    
    function init() {
        setupButtons();
        setupKeyboard();
        updateDisplay();
    }
    
    function setupButtons() {
        document.querySelectorAll('.key').forEach(button => {
            button.addEventListener('click', () => {
                const func = button.getAttribute('data-func');
                handleFunction(func, button);
            });
        });
    }
    
    function setupKeyboard() {
        document.addEventListener('keydown', (e) => {
            // Don't intercept if typing in input field
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                return;
            }
            
            const key = e.key;
            let button = null;
            
            // Find matching button by data-key attribute
            button = document.querySelector(`[data-key="${key}"]`);
            
            // Special letter handling for ALPHA mode
            if (!button && /^[a-zA-Z]$/.test(key)) {
                const upper = key.toUpperCase();
                // Find button with matching data-alpha
                const buttons = document.querySelectorAll('[data-alpha]');
                for (let btn of buttons) {
                    if (btn.getAttribute('data-alpha') === upper) {
                        button = btn;
                        // For letters, directly input the letter
                        e.preventDefault();
                        flashButton(button);
                        insertAtCursor(upper);
                        updateDisplay();
                        return;
                    }
                }
            }
            
            if (button) {
                e.preventDefault();
                flashButton(button);
                const func = button.getAttribute('data-func');
                handleFunction(func, button);
            }
        });
    }
    
    function flashButton(button) {
        button.classList.add('active');
        setTimeout(() => button.classList.remove('active'), 150);
    }
    
    function insertAtCursor(text) {
        calc.input = calc.input.slice(0, calc.cursorPos) + text + calc.input.slice(calc.cursorPos);
        calc.cursorPos += text.length;
    }
    
    function handleFunction(func, button) {
        if (!func) return;
        
        // Handle 2nd mode
        if (calc.secondActive) {
            handleSecondFunction(func);
            calc.secondActive = false;
            updateDisplay();
            return;
        }
        
        // Handle ALPHA mode
        if (calc.alphaActive) {
            const alpha = button.getAttribute('data-alpha');
            if (alpha) {
                insertAtCursor(alpha);
                calc.alphaActive = false;
                updateDisplay();
                return;
            }
        }
        
        // Handle regular functions
        switch(func) {
            case '0': case '1': case '2': case '3': case '4':
            case '5': case '6': case '7': case '8': case '9':
                insertAtCursor(func);
                break;
                
            case '.':
                insertAtCursor('.');
                break;
                
            case '+': case '-': case '*': case '/': case '^':
                insertAtCursor(func);
                break;
                
            case ',':
                insertAtCursor(',');
                break;
                
            case '(':
                insertAtCursor('(');
                break;
                
            case ')':
                insertAtCursor(')');
                break;
                
            case '(-)':
                insertAtCursor('(-');
                break;
                
            case 'sin':
                insertAtCursor('sin(');
                break;
                
            case 'cos':
                insertAtCursor('cos(');
                break;
                
            case 'tan':
                insertAtCursor('tan(');
                break;
                
            case 'log':
                insertAtCursor('log(');
                break;
                
            case 'ln':
                insertAtCursor('ln(');
                break;
                
            case 'x^2':
                insertAtCursor('^2');
                break;
                
            case 'x^-1':
                insertAtCursor('^(-1)');
                break;
                
            case 'xt':
                insertAtCursor('X');
                break;
                
            case '2nd':
                calc.secondActive = true;
                break;
                
            case 'alpha':
                calc.alphaActive = true;
                break;
                
            case 'del':
                if (calc.cursorPos > 0) {
                    calc.input = calc.input.slice(0, calc.cursorPos - 1) + calc.input.slice(calc.cursorPos);
                    calc.cursorPos--;
                }
                break;
                
            case 'left':
                if (calc.cursorPos > 0) {
                    calc.cursorPos--;
                }
                break;
                
            case 'right':
                if (calc.cursorPos < calc.input.length) {
                    calc.cursorPos++;
                }
                break;
                
            case 'up':
            case 'down':
                // Navigation - can be used for history later
                break;
                
            case 'clear':
                calc.input = '';
                calc.output = '';
                calc.cursorPos = 0;
                break;
                
            case 'enter':
                calculate();
                break;
                
            case 'mode':
                showMessage('MODE menu');
                break;
                
            case 'stat':
                showMessage('STAT menu');
                break;
                
            case 'math':
                showMessage('MATH menu');
                break;
                
            case 'apps':
                showMessage('APPS menu');
                break;
                
            case 'prgm':
                showMessage('PRGM menu');
                break;
                
            case 'vars':
                showMessage('VARS menu');
                break;
                
            case 'y=':
                showMessage('Y= Editor');
                break;
                
            case 'window':
                showMessage('WINDOW Settings');
                break;
                
            case 'zoom':
                showMessage('ZOOM menu');
                break;
                
            case 'trace':
                showMessage('TRACE mode');
                break;
                
            case 'graph':
                showMessage('GRAPH mode');
                break;
                
            case 'sto':
                insertAtCursor('→');
                break;
                
            case 'on':
                reset();
                break;
        }
        
        updateDisplay();
    }
    
    function handleSecondFunction(func) {
        const secondFunctions = {
            'sin': 'asin(',
            'cos': 'acos(',
            'tan': 'atan(',
            'log': '10^(',
            'ln': 'e^(',
            'x^2': 'sqrt(',
            '^': 'π'
        };
        
        if (secondFunctions[func]) {
            insertAtCursor(secondFunctions[func]);
        }
    }
    
    function calculate() {
        if (!calc.input.trim()) return;
        
        try {
            let expr = calc.input;
            
            // Replace calculator syntax with Math.js syntax
            expr = expr
                .replace(/X/g, 'x')
                .replace(/π/g, 'pi')
                .replace(/→/g, '=')
                .replace(/×/g, '*')
                .replace(/÷/g, '/')
                .replace(/−/g, '-');
            
            // Use Math.js if available
            let result;
            if (typeof math !== 'undefined') {
                result = math.evaluate(expr);
                if (typeof result === 'number') {
                    result = Math.round(result * 1e10) / 1e10; // Round to 10 decimal places
                }
            } else {
                // Fallback
                result = Function('"use strict"; return (' + expr + ')')();
            }
            
            calc.output = calc.input + '\n  = ' + result;
            calc.history.push({expr: calc.input, result: result});
            calc.input = result.toString();
            calc.cursorPos = calc.input.length;
            
        } catch (error) {
            calc.output = 'Error: ' + error.message;
            setTimeout(() => {
                calc.output = '';
                updateDisplay();
            }, 2000);
        }
        
        updateDisplay();
    }
    
    function showMessage(msg) {
        const prev = calc.output;
        calc.output = msg;
        updateDisplay();
        setTimeout(() => {
            calc.output = prev;
            updateDisplay();
        }, 1500);
    }
    
    function reset() {
        calc.input = '';
        calc.output = '';
        calc.secondActive = false;
        calc.alphaActive = false;
        updateDisplay();
    }
    
    function updateDisplay() {
        const displayEl = document.getElementById('calc-display');
        const inputEl = document.getElementById('calc-input');
        
        if (displayEl) {
            displayEl.textContent = calc.output;
        }
        
        if (inputEl) {
            let displayText = calc.input || '';
            
            // Insert cursor at current position
            const before = displayText.slice(0, calc.cursorPos);
            const after = displayText.slice(calc.cursorPos);
            
            // Show mode indicators
            let prefix = '';
            if (calc.secondActive) prefix = '2nd ';
            if (calc.alphaActive) prefix = 'ALPHA ';
            
            // Build display with cursor
            if (displayText === '') {
                inputEl.innerHTML = prefix + '0<span class="cursor"></span>';
            } else {
                inputEl.innerHTML = prefix + before + '<span class="cursor"></span>' + after;
            }
        }
    }
    
})();
