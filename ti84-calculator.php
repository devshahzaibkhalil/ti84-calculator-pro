<?php
/**
 * Plugin Name: TI-84 Calculator Pro
 * Plugin URI: https://yoursite.com
 * Description: Exact TI-84 Calculator matching ti84calcpro.com
 * Version: 2.0.0
 * Author: Your Name
 * License: GPL v2 or later
 */

if (!defined('ABSPATH')) exit;

class TI84_Calculator {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_shortcode('ti84_calculator', array($this, 'render_calculator'));
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('ti84-calculator-style', plugins_url('css/ti84-calculator.css', __FILE__), array(), '2.0.0');
        wp_enqueue_script('ti84-calculator-script', plugins_url('js/ti84-calculator.js', __FILE__), array(), '2.0.0', true);
        wp_enqueue_script('mathjs', 'https://cdnjs.cloudflare.com/ajax/libs/mathjs/11.11.0/math.min.js', array(), '11.11.0', true);
    }
    
    public function render_calculator($atts) {
        ob_start();
        ?>
        <div class="ti84-calc-container">
            <div class="ti84-calc">
                <div class="calc-brand">TI84CalcPro.com</div>
                
                <!-- Screen -->
                <div class="calc-screen">
                    <div class="screen-header">NORMAL FLOAT AUTO REAL RADIAN HP</div>
                    <div class="screen-display" id="calc-display"></div>
                    <div class="screen-input" id="calc-input">0</div>
                    <canvas id="calc-graph" width="300" height="200" style="display:none;"></canvas>
                </div>
                
                <!-- Keypad -->
                <div class="calc-keypad">
                    <!-- Row 1: Top gray buttons -->
                    <div class="key-row">
                        <button class="key key-gray" data-func="y=" data-key="">
                            <span class="key-second">statplot</span>
                            <span class="key-alpha">F1</span>
                            <span class="key-main">y=</span>
                        </button>
                        <button class="key key-gray" data-func="window" data-key="">
                            <span class="key-second">tblset</span>
                            <span class="key-alpha">F2</span>
                            <span class="key-main">window</span>
                        </button>
                        <button class="key key-gray" data-func="zoom" data-key="">
                            <span class="key-second">format</span>
                            <span class="key-alpha">F3</span>
                            <span class="key-main">zoom</span>
                        </button>
                        <button class="key key-gray" data-func="trace" data-key="">
                            <span class="key-second">calc</span>
                            <span class="key-alpha">F4</span>
                            <span class="key-main">trace</span>
                        </button>
                        <button class="key key-gray" data-func="graph" data-key="">
                            <span class="key-second">table</span>
                            <span class="key-alpha">F5</span>
                            <span class="key-main">graph</span>
                        </button>
                    </div>
                    
                    <!-- Row 2: 2nd, mode, del, arrows -->
                    <div class="key-row">
                        <button class="key key-blue" data-func="2nd" data-key="">
                            <span class="key-main">2nd</span>
                        </button>
                        <button class="key key-black" data-func="mode" data-key="m">
                            <span class="key-second">quit</span>
                            <span class="key-main">mode</span>
                        </button>
                        <button class="key key-black" data-func="del" data-key="Backspace">
                            <span class="key-second">ins</span>
                            <span class="key-main">del</span>
                        </button>
                        <button class="key key-arrow" data-func="left" data-key="ArrowLeft">◄</button>
                        <button class="key key-arrow" data-func="right" data-key="ArrowRight">►</button>
                    </div>
                    
                    <!-- Row 3: alpha, x,t, stat, arrows -->
                    <div class="key-row">
                        <button class="key key-green" data-func="alpha" data-key="">
                            <span class="key-second">a-lock</span>
                            <span class="key-main">alpha</span>
                        </button>
                        <button class="key key-black" data-func="xt" data-key="x">
                            <span class="key-second">link</span>
                            <span class="key-alpha green">θ</span>
                            <span class="key-main">X,T,θ,n</span>
                        </button>
                        <button class="key key-black" data-func="stat" data-key="s">
                            <span class="key-second">list</span>
                            <span class="key-main">stat</span>
                        </button>
                        <button class="key key-arrow" data-func="up" data-key="ArrowUp">▲</button>
                        <button class="key key-arrow" data-func="down" data-key="ArrowDown">▼</button>
                    </div>
                    
                    <!-- Row 4: math, apps, prgm, vars, clear -->
                    <div class="key-row">
                        <button class="key key-black" data-func="math" data-key="" data-alpha="A">
                            <span class="key-second">test</span>
                            <span class="key-alpha green">A</span>
                            <span class="key-main">math</span>
                        </button>
                        <button class="key key-black" data-func="apps" data-key="" data-alpha="B">
                            <span class="key-second">angle</span>
                            <span class="key-alpha green">B</span>
                            <span class="key-main">apps</span>
                        </button>
                        <button class="key key-black" data-func="prgm" data-key="" data-alpha="C">
                            <span class="key-second">draw</span>
                            <span class="key-alpha green">C</span>
                            <span class="key-main">prgm</span>
                        </button>
                        <button class="key key-black" data-func="vars" data-key="">
                            <span class="key-second">distr</span>
                            <span class="key-main">vars</span>
                        </button>
                        <button class="key key-black" data-func="clear" data-key="Escape">
                            <span class="key-main">clear</span>
                        </button>
                    </div>
                    
                    <!-- Row 5: x^-1, sin, cos, tan, ^ -->
                    <div class="key-row">
                        <button class="key key-black" data-func="x^-1" data-key="" data-alpha="D">
                            <span class="key-second">matrix</span>
                            <span class="key-alpha green">D</span>
                            <span class="key-main">x⁻¹</span>
                        </button>
                        <button class="key key-black" data-func="sin" data-key="" data-alpha="E">
                            <span class="key-second">sin⁻¹</span>
                            <span class="key-alpha green">E</span>
                            <span class="key-main">sin</span>
                        </button>
                        <button class="key key-black" data-func="cos" data-key="" data-alpha="F">
                            <span class="key-second">cos⁻¹</span>
                            <span class="key-alpha green">F</span>
                            <span class="key-main">cos</span>
                        </button>
                        <button class="key key-black" data-func="tan" data-key="" data-alpha="G">
                            <span class="key-second">tan⁻¹</span>
                            <span class="key-alpha green">G</span>
                            <span class="key-main">tan</span>
                        </button>
                        <button class="key key-black" data-func="^" data-key="^" data-alpha="H">
                            <span class="key-second">π</span>
                            <span class="key-alpha green">H</span>
                            <span class="key-main">^</span>
                        </button>
                    </div>
                    
                    <!-- Row 6: x^2, comma, (, ), / -->
                    <div class="key-row">
                        <button class="key key-black" data-func="x^2" data-key="" data-alpha="I">
                            <span class="key-second">√</span>
                            <span class="key-alpha green">I</span>
                            <span class="key-main">x²</span>
                        </button>
                        <button class="key key-white" data-func="," data-key="," data-alpha="J">
                            <span class="key-second">EE</span>
                            <span class="key-alpha green">J</span>
                            <span class="key-main">,</span>
                        </button>
                        <button class="key key-white" data-func="(" data-key="(" data-alpha="K">
                            <span class="key-second">{</span>
                            <span class="key-alpha green">K</span>
                            <span class="key-main">(</span>
                        </button>
                        <button class="key key-white" data-func=")" data-key=")" data-alpha="L">
                            <span class="key-second">}</span>
                            <span class="key-alpha green">L</span>
                            <span class="key-main">)</span>
                        </button>
                        <button class="key key-white" data-func="/" data-key="/" data-alpha="M">
                            <span class="key-second">e</span>
                            <span class="key-alpha green">M</span>
                            <span class="key-main">÷</span>
                        </button>
                    </div>
                    
                    <!-- Row 7: log, 7, 8, 9, * -->
                    <div class="key-row">
                        <button class="key key-black" data-func="log" data-key="l" data-alpha="N">
                            <span class="key-second">10^x</span>
                            <span class="key-alpha green">N</span>
                            <span class="key-main">log</span>
                        </button>
                        <button class="key key-white" data-func="7" data-key="7" data-alpha="O">
                            <span class="key-second">u</span>
                            <span class="key-alpha green">O</span>
                            <span class="key-main">7</span>
                        </button>
                        <button class="key key-white" data-func="8" data-key="8">
                            <span class="key-second">v</span>
                            <span class="key-main">8</span>
                        </button>
                        <button class="key key-white" data-func="9" data-key="9">
                            <span class="key-second">w</span>
                            <span class="key-main">9</span>
                        </button>
                        <button class="key key-white" data-func="*" data-key="*">
                            <span class="key-second">[</span>
                            <span class="key-main">×</span>
                        </button>
                    </div>
                    
                    <!-- Row 8: ln, 4, 5, 6, - -->
                    <div class="key-row">
                        <button class="key key-black" data-func="ln" data-key="n" data-alpha="S">
                            <span class="key-second">e^x</span>
                            <span class="key-alpha green">S</span>
                            <span class="key-main">ln</span>
                        </button>
                        <button class="key key-white" data-func="4" data-key="4" data-alpha="T">
                            <span class="key-second">L4</span>
                            <span class="key-alpha green">T</span>
                            <span class="key-main">4</span>
                        </button>
                        <button class="key key-white" data-func="5" data-key="5">
                            <span class="key-second">L5</span>
                            <span class="key-main">5</span>
                        </button>
                        <button class="key key-white" data-func="6" data-key="6">
                            <span class="key-second">L6</span>
                            <span class="key-main">6</span>
                        </button>
                        <button class="key key-white" data-func="-" data-key="-" data-alpha="W">
                            <span class="key-second">]</span>
                            <span class="key-alpha green">W</span>
                            <span class="key-main">−</span>
                        </button>
                    </div>
                    
                    <!-- Row 9: sto, 1, 2, 3, + -->
                    <div class="key-row">
                        <button class="key key-black" data-func="sto" data-key="" data-alpha="X">
                            <span class="key-second">rcl</span>
                            <span class="key-alpha green">X</span>
                            <span class="key-main">sto►</span>
                        </button>
                        <button class="key key-white" data-func="1" data-key="1" data-alpha="Y">
                            <span class="key-second">L1</span>
                            <span class="key-alpha green">Y</span>
                            <span class="key-main">1</span>
                        </button>
                        <button class="key key-white" data-func="2" data-key="2" data-alpha="Z">
                            <span class="key-second">L2</span>
                            <span class="key-alpha green">Z</span>
                            <span class="key-main">2</span>
                        </button>
                        <button class="key key-white" data-func="3" data-key="3" data-alpha="θ">
                            <span class="key-second">L3</span>
                            <span class="key-alpha green">θ</span>
                            <span class="key-main">3</span>
                        </button>
                        <button class="key key-white" data-func="+" data-key="+">
                            <span class="key-second">mem</span>
                            <span class="key-alpha green">"</span>
                            <span class="key-main">+</span>
                        </button>
                    </div>
                    
                    <!-- Row 10: on, 0, ., (-), enter -->
                    <div class="key-row">
                        <button class="key key-black" data-func="on" data-key="">
                            <span class="key-second">off</span>
                            <span class="key-main">on</span>
                        </button>
                        <button class="key key-white" data-func="0" data-key="0">
                            <span class="key-second">catalog</span>
                            <span class="key-main">0</span>
                        </button>
                        <button class="key key-white" data-func="." data-key=".">
                            <span class="key-second">i</span>
                            <span class="key-main">.</span>
                        </button>
                        <button class="key key-white" data-func="(-)" data-key="">
                            <span class="key-second">ans</span>
                            <span class="key-main">(−)</span>
                        </button>
                        <button class="key key-blue key-enter" data-func="enter" data-key="Enter">
                            <span class="key-second">entry/solve</span>
                            <span class="key-main">enter</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

new TI84_Calculator();
