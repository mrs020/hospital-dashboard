<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Statistics Dashboard - June 2568</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 1.2em;
        }
        
        .navigation {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .nav-btn {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.6);
        }
        
        .nav-btn.active {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }
        
        .page {
            display: none;
        }
        
        .page.active {
            display: block;
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .chart-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .chart-title {
            font-size: 1.5em;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        .chart-wrapper {
            position: relative;
            height: 400px;
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #3498db;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-value {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 1.1em;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .summary-card:hover {
            transform: scale(1.05);
        }
        
        .summary-card h3 {
            font-size: 1.3em;
            margin-bottom: 10px;
        }
        
        .summary-card .value {
            font-size: 2.2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .table-container {
            overflow-x: auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        
        th {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .trend-up {
            color: #27ae60;
            font-weight: bold;
        }
        
        .trend-down {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .trend-neutral {
            color: #f39c12;
            font-weight: bold;
        }
        
        .highlight {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
        
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .insurance-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .insurance-title {
            font-size: 1.3em;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .bed-status {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .status-high { background: #e74c3c; }
        .status-medium { background: #f39c12; }
        .status-low { background: #27ae60; }
        .status-very-low { background: #95a5a6; }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .navigation {
                flex-direction: column;
            }
            
            .chart-wrapper {
                height: 300px;
            }
            
            .two-column {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 รายงานสถิติโรงพยาบาล</h1>
            <p>ประจำเดือนมิถุนายน 2568 | กลุ่มงานเวชระเบียนและข้อมูลทางการแพทย์</p>
        </div>
        
        <div class="navigation">
            <button class="nav-btn active" onclick="showPage('summary')">📊 สรุปภาพรวม</button>
            <button class="nav-btn" onclick="showPage('outpatient')">🚶 ผู้ป่วยนอก</button>
            <button class="nav-btn" onclick="showPage('inpatient')">🛏️ ผู้ป่วยใน</button>
            <button class="nav-btn" onclick="showPage('bed-occupancy')">📈 อัตราครองเตียง</button>
            <button class="nav-btn" onclick="showPage('financial')">💰 ข้อมูลทางการเงิน</button>
        </div>
        
        <!-- Summary Page -->
        <div id="summary" class="page active">
            <div class="chart-container">
                <div class="chart-title">📊 สรุปผลการดำเนินงาน เดือนมิถุนายน 2568</div>
                <div class="summary-grid">
                    <div class="summary-card">
                        <h3>ผู้ป่วยนอก</h3>
                        <div class="value">26,624</div>
                        <p>ครั้ง/เดือน</p>
                    </div>
                    <div class="summary-card">
                        <h3>ผู้ป่วยนอก</h3>
                        <div class="value">1,117</div>
                        <p>ครั้ง/วัน</p>
                    </div>
                    <div class="summary-card">
                        <h3>ผู้ป่วยใน รับใหม่</h3>
                        <div class="value">1,375</div>
                        <p>ราย/เดือน</p>
                    </div>
                    <div class="summary-card">
                        <h3>ผู้ป่วยใน รับใหม่</h3>
                        <div class="value">45</div>
                        <p>ราย/วัน</p>
                    </div>
                    <div class="summary-card">
                        <h3>อัตราครองเตียง</h3>
                        <div class="value">64.23%</div>
                        <p>ภาพรวม</p>
                    </div>
                    <div class="summary-card">
                        <h3>CMI</h3>
                        <div class="value">1.68</div>
                        <p>ค่าดัชนี</p>
                    </div>
                </div>
                
                <div class="highlight">
                    <h3>📈 จุดเด่นประจำเดือน</h3>
                    <p>• ผู้ป่วยนอกลดลงจากเดือนก่อน (-3,161 ครั้ง)<br>
                    • อัตราครองเตียง ICU อยู่ในระดับสูง (80.22%)<br>
                    • ค่า CMI เพิ่มขึ้นเป็น 1.68 แสดงถึงคุณภาพการรักษาที่ดีขึ้น<br>
                    • หอผู้ป่วยสูติกรรมมีอัตราครองเตียงต่ำ ต้องเพิ่มการประชาสัมพันธ์</p>
                </div>
            </div>
        </div>
        
        <!-- Outpatient Page -->
        <div id="outpatient" class="page">
            <div class="chart-container">
                <div class="chart-title">🚶 จำนวนผู้มารับบริการแผนกผู้ป่วยนอก (แนวโน้ม 9 เดือน)</div>
                <div class="chart-wrapper">
                    <canvas id="outpatientChart"></canvas>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value trend-down">26,624</div>
                    <div class="stat-label">ครั้ง/เดือน (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value trend-down">1,117</div>
                    <div class="stat-label">ครั้ง/วัน (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">-3,161</div>
                    <div class="stat-label">เปลี่ยนแปลงจากเดือนก่อน</div>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">📊 จำนวนผู้ป่วยนอกแยกตามสิทธิการรักษา (มิถุนายน 2568)</div>
                <div class="chart-wrapper">
                    <canvas id="outpatientByInsuranceChart"></canvas>
                </div>
            </div>
            
            <div class="two-column">
                <div class="insurance-card">
                    <div class="insurance-title">📊 หลักประกันสุขภาพถ้วนหน้า (UCS)</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="ucsChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 16,588 ครั้ง</p>
                </div>
                
                <div class="insurance-card">
                    <div class="insurance-title">🏛️ ข้าราชการ/เบิกต้นสังกัด (OFC)</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="ofcChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 6,005 ครั้ง</p>
                </div>
            </div>
            
            <div class="two-column">
                <div class="insurance-card">
                    <div class="insurance-title">💼 ประกันสังคม (SSS)</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="sssChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 1,947 ครั้ง</p>
                </div>
                
                <div class="insurance-card">
                    <div class="insurance-title">🏛️ องค์กรปกครองส่วนท้องถิ่น (LGO)</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="lgoChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 898 ครั้ง</p>
                </div>
            </div>
        </div>
        
        <!-- Inpatient Page -->
        <div id="inpatient" class="page">
            <div class="chart-container">
                <div class="chart-title">🛏️ จำนวนผู้ป่วยในรับใหม่ (แนวโน้ม 9 เดือน)</div>
                <div class="chart-wrapper">
                    <canvas id="inpatientChart"></canvas>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value trend-down">1,375</div>
                    <div class="stat-label">ราย/เดือน (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value trend-down">45</div>
                    <div class="stat-label">ราย/วัน (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">197</div>
                    <div class="stat-label">ผู้ป่วยที่กำลังรักษา (ราย/วัน)</div>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">📊 ผู้ป่วยในแยกตามสิทธิการรักษา (มิถุนายน 2568)</div>
                <div class="chart-wrapper">
                    <canvas id="inpatientByInsuranceChart"></canvas>
                </div>
            </div>
            
            <div class="two-column">
                <div class="insurance-card">
                    <div class="insurance-title">📈 UCS - ผู้ป่วยในรับใหม่</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="inpatientUCSChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 1,108 ราย</p>
                </div>
                
                <div class="insurance-card">
                    <div class="insurance-title">📈 OFC - ผู้ป่วยในรับใหม่</div>
                    <div class="chart-wrapper" style="height: 300px;">
                        <canvas id="inpatientOFCChart"></canvas>
                    </div>
                    <p><strong>มิถุนายน 2568:</strong> 151 ราย</p>
                </div>
            </div>
        </div>
        
        <!-- Bed Occupancy Page -->
        <div id="bed-occupancy" class="page">
            <div class="chart-container">
                <div class="chart-title">📈 อัตราครองเตียงภาพรวม (แนวโน้ม 9 เดือน)</div>
                <div class="chart-wrapper">
                    <canvas id="bedOccupancyChart"></canvas>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">🏥 อัตราครองเตียงรายหอผู้ป่วยสามัญ (มิถุนายน 2568)</div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>แผนก</th>
                                <th>จำนวนเตียง</th>
                                <th>อัตราครองเตียง (%)</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>กุมารเวชกรรม</td>
                                <td>25</td>
                                <td>36.48%</td>
                                <td><span class="bed-status status-low">ต่ำ</span></td>
                            </tr>
                            <tr>
                                <td>อายุรกรรมชาย</td>
                                <td>27</td>
                                <td>84.83%</td>
                                <td><span class="bed-status status-high">สูง</span></td>
                            </tr>
                            <tr>
                                <td>Stroke Unit</td>
                                <td>8</td>
                                <td>71.77%</td>
                                <td><span class="bed-status status-medium">ปานกลาง-สูง</span></td>
                            </tr>
                            <tr>
                                <td>อายุรกรรมหญิง</td>
                                <td>28</td>
                                <td>81.91%</td>
                                <td><span class="bed-status status-high">สูง</span></td>
                            </tr>
                            <tr>
                                <td>ศัลยกรรมชาย</td>
                                <td>24</td>
                                <td>81.59%</td>
                                <td><span class="bed-status status-high">สูง</span></td>
                            </tr>
                            <tr>
                                <td>ศัลยกรรมหญิง</td>
                                <td>24</td>
                                <td>72.72%</td>
                                <td><span class="bed-status status-medium">ปานกลาง-สูง</span></td>
                            </tr>
                            <tr>
                                <td>สูติกรรมมารดาก่อนคลอด</td>
                                <td>13</td>
                                <td>42.47%</td>
                                <td><span class="bed-status status-low">ต่ำ</span></td>
                            </tr>
                            <tr>
                                <td>สูติกรรมมารดาหลังคลอด</td>
                                <td>14</td>
                                <td>14.94%</td>
                                <td><span class="bed-status status-very-low">ต่ำมาก</span></td>
                            </tr>
                            <tr>
                                <td>NCU</td>
                                <td>11</td>
                                <td>9.45%</td>
                                <td><span class="bed-status status-very-low">ต่ำมาก</span></td>
                            </tr>
                            <tr>
                                <td>NICU</td>
                                <td>6</td>
                                <td>36.56%</td>
                                <td><span class="bed-status status-low">ต่ำ</span></td>
                            </tr>
                            <tr>
                                <td>ICU</td>
                                <td>23</td>
                                <td>80.22%</td>
                                <td><span class="bed-status status-high">สูง</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">🏨 อัตราครองเตียงหอพิเศษ (มิถุนายน 2568)</div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>หอพิเศษ</th>
                                <th>จำนวนเตียง</th>
                                <th>อัตราครองเตียง (%)</th>
                                <th>สถานะ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>พิเศษ 6/1 เดี่ยว</td><td>10</td><td>78.06%</td><td><span class="bed-status status-medium">ปานกลาง-สูง</span></td></tr>
                            <tr><td>พิเศษ 6/1 รวม</td><td>4</td><td>0.00%</td><td><span class="bed-status status-very-low">ไม่มีผู้ป่วย</span></td></tr>
                            <tr><td>พิเศษ 6/1 VIP</td><td>1</td><td>70.97%</td><td><span class="bed-status status-medium">ปานกลาง</span></td></tr>
                            <tr><td>พิเศษ 6/2 เดี่ยว</td><td>10</td><td>73.55%</td><td><span class="bed-status status-medium">ปานกลาง</span></td></tr>
                            <tr><td>พิเศษ 6/2 VIP</td><td>1</td><td>77.42%</td><td><span class="bed-status status-medium">ปานกลาง-สูง</span></td></tr>
                            <tr><td>พิเศษ 6/3 เดี่ยว</td><td>10</td><td>81.61%</td><td><span class="bed-status status-high">สูง</span></td></tr>
                            <tr><td>พิเศษ 6/3 รวม</td><td>4</td><td>9.68%</td><td><span class="bed-status status-very-low">ต่ำมาก</span></td></tr>
                            <tr><td>พิเศษ 6/3 VIP</td><td>1</td><td>74.19%</td><td><span class="bed-status status-medium">ปานกลาง</span></td></tr>
                            <tr><td>พิเศษ 6/4 เดี่ยว</td><td>9</td><td>65.59%</td><td><span class="bed-status status-low">ต่ำ-ปานกลาง</span></td></tr>
                            <tr><td>พิเศษ 6/4 VIP</td><td>1</td><td>51.61%</td><td><span class="bed-status status-low">ต่ำ</span></td></tr>
                            <tr><td>พิเศษกุมารเวชกรรม</td><td>5</td><td>4.84%</td><td><span class="bed-status status-very-low">ต่ำมาก</span></td></tr>
                            <tr><td>พิเศษ NCU</td><td>5</td><td>0.00%</td><td><span class="bed-status status-very-low">ไม่มีผู้ป่วย</span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Financial Page -->
        <div id="financial" class="page">
            <div class="chart-container">
                <div class="chart-title">💰 ค่าน้ำหนักสัมพัทธ์รวม (Sum AdjRW)</div>
                <div class="chart-wrapper">
                    <canvas id="adjRWChart"></canvas>
                </div>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">📊 ค่าดัชนี CMI (Case Mix Index)</div>
                <div class="chart-wrapper">
                    <canvas id="cmiChart"></canvas>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">2,319.77</div>
                    <div class="stat-label">Sum AdjRW (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">1.68</div>
                    <div class="stat-label">CMI (มิถุนายน 2568)</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value trend-up">+0.08</div>
                    <div class="stat-label">เปลี่ยนแปลง CMI จากเดือนก่อน</div>
                </div>
            </div>
            
            <div class="highlight">
                <h3>💡 ข้อมูลสำคัญ</h3>
                <p>• ค่า AdjRW ลดลงจากเดือนก่อน (-178.87)<br>
                • ค่า CMI เพิ่มขึ้นเป็น 1.68 แสดงถึงความซับซ้อนของผู้ป่วยที่เพิ่มขึ้น<br>
                • แนวโน้มค่า CMI มีเสถียรภาพในช่วง 1.6-1.7</p>
            </div>
        </div>
    </div>
    
    <script>
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.font.size = 12;
        
        const months = ['พฤศจิ 66', 'พฤษภาคม 67', 'มิถุนายน 67', 'ธันวาคม 67', 'มกราคม 68', 'กุมภาพันธ์ 68', 'มีนาคม 68', 'เมษายน 68', 'พฤษภาคม 68', 'มิถุนายน 68'];
        
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => page.classList.remove('active'));
            // Remove active from all buttons
            document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
            // Show selected page
            document.getElementById(pageId).classList.add('active');
            // Add active to clicked button
            event.target.classList.add('active');
            
            // Initialize charts when page is shown
            setTimeout(() => {
                if (pageId === 'outpatient') initOutpatientCharts();
                if (pageId === 'inpatient') initInpatientCharts();
                if (pageId === 'bed-occupancy') initBedOccupancyCharts();
                if (pageId === 'financial') initFinancialCharts();
            }, 100);
        }
        
        function initOutpatientCharts() {
            // Main outpatient chart
            const ctx1 = document.getElementById('outpatientChart');
            if (ctx1 && !ctx1.chart) {
                ctx1.chart = new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'ครั้ง/เดือน',
                            data: [24418, 28786, 31420, 24001, 24948, 26048, 23572, 27937, 29785, 26624],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3498db',
                            pointBorderColor: '#2980b9',
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                }
                            }
                        }
                    }
                });
            }
            
            // Outpatient by insurance pie chart
            const ctx2 = document.getElementById('outpatientByInsuranceChart');
            if (ctx2 && !ctx2.chart) {
                ctx2.chart = new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: ['UCS', 'OFC', 'SSS', 'LGO'],
                        datasets: [{
                            data: [16588, 6005, 1947, 898],
                            backgroundColor: [
                                'rgba(52, 152, 219, 0.8)',
                                'rgba(46, 204, 113, 0.8)',
                                'rgba(155, 89, 182, 0.8)',
                                'rgba(241, 196, 15, 0.8)'
                            ],
                            borderWidth: 3,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            }
                        }
                    }
                });
            }
            
            // UCS trend chart
            const ctx3 = document.getElementById('ucsChart');
            if (ctx3 && !ctx3.chart) {
                ctx3.chart = new Chart(ctx3, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'UCS',
                            data: [16319, 15805, 18039, 14963, 16125, 17137, 15176, 18334, 19309, 16588],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // OFC trend chart
            const ctx4 = document.getElementById('ofcChart');
            if (ctx4 && !ctx4.chart) {
                ctx4.chart = new Chart(ctx4, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'OFC',
                            data: [5480, 6006, 6269, 4920, 5244, 5898, 5162, 5806, 6439, 6005],
                            borderColor: '#2ecc71',
                            backgroundColor: 'rgba(46, 204, 113, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // SSS trend chart
            const ctx5 = document.getElementById('sssChart');
            if (ctx5 && !ctx5.chart) {
                ctx5.chart = new Chart(ctx5, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'SSS',
                            data: [2008, 2111, 2080, 1719, 1867, 1910, 1718, 1937, 2057, 1947],
                            borderColor: '#9b59b6',
                            backgroundColor: 'rgba(155, 89, 182, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // LGO trend chart
            const ctx6 = document.getElementById('lgoChart');
            if (ctx6 && !ctx6.chart) {
                ctx6.chart = new Chart(ctx6, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'LGO',
                            data: [615, 868, 751, 637, 786, 707, 726, 841, 747, 898],
                            borderColor: '#f1c40f',
                            backgroundColor: 'rgba(241, 196, 15, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
        }
        
        function initInpatientCharts() {
            // Main inpatient chart
            const ctx1 = document.getElementById('inpatientChart');
            if (ctx1 && !ctx1.chart) {
                ctx1.chart = new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'ราย/เดือน',
                            data: [1362, 1501, 1458, 1329, 1433, 1481, 1326, 1401, 1564, 1375],
                            borderColor: '#e74c3c',
                            backgroundColor: 'rgba(231, 76, 60, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#e74c3c',
                            pointBorderColor: '#c0392b',
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // Inpatient by insurance pie chart
            const ctx2 = document.getElementById('inpatientByInsuranceChart');
            if (ctx2 && !ctx2.chart) {
                ctx2.chart = new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: ['UCS', 'OFC', 'SSS', 'LGO'],
                        datasets: [{
                            data: [1108, 151, 75, 14],
                            backgroundColor: [
                                'rgba(52, 152, 219, 0.8)',
                                'rgba(46, 204, 113, 0.8)',
                                'rgba(155, 89, 182, 0.8)',
                                'rgba(241, 196, 15, 0.8)'
                            ],
                            borderWidth: 3,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            }
                        }
                    }
                });
            }
            
            // Inpatient UCS trend
            const ctx3 = document.getElementById('inpatientUCSChart');
            if (ctx3 && !ctx3.chart) {
                ctx3.chart = new Chart(ctx3, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'UCS ผู้ป่วยใน',
                            data: [1077, 1195, 1215, 1045, 1084, 1207, 1060, 1085, 1337, 1108],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // Inpatient OFC trend
            const ctx4 = document.getElementById('inpatientOFCChart');
            if (ctx4 && !ctx4.chart) {
                ctx4.chart = new Chart(ctx4, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'OFC ผู้ป่วยใน',
                            data: [123, 145, 140, 130, 178, 143, 124, 140, 157, 151],
                            borderColor: '#2ecc71',
                            backgroundColor: 'rgba(46, 204, 113, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
        }
        
        function initBedOccupancyCharts() {
            const ctx = document.getElementById('bedOccupancyChart');
            if (ctx && !ctx.chart) {
                ctx.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'อัตราครองเตียง (%)',
                            data: [71.86, 74.44, 77.50, 74.66, 72.86, 70.55, 68.07, 62.38, 74.19, 64.23],
                            borderColor: '#f39c12',
                            backgroundColor: 'rgba(243, 156, 18, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#f39c12',
                            pointBorderColor: '#e67e22',
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                max: 100,
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                }
                            }
                        }
                    }
                });
            }
        }
        
        function initFinancialCharts() {
            // AdjRW chart
            const ctx1 = document.getElementById('adjRWChart');
            if (ctx1 && !ctx1.chart) {
                ctx1.chart = new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Sum AdjRW',
                            data: [2312.10, 2510.41, 2612.72, 2314.79, 2466.94, 2410.88, 2186.46, 2229.20, 2498.90, 2319.77],
                            backgroundColor: 'rgba(26, 188, 156, 0.8)',
                            borderColor: '#1abc9c',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false
                            }
                        }
                    }
                });
            }
            
            // CMI chart
            const ctx2 = document.getElementById('cmiChart');
            if (ctx2 && !ctx2.chart) {
                ctx2.chart = new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'CMI',
                            data: [1.70, 1.72, 1.79, 1.74, 1.59, 1.62, 1.65, 1.65, 1.60, 1.68],
                            borderColor: '#9b59b6',
                            backgroundColor: 'rgba(155, 89, 182, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#9b59b6',
                            pointBorderColor: '#8e44ad',
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                min: 1.0,
                                max: 2.0
                            }
                        }
                    }
                });
            }
        }
        
        // Responsive handling
        window.addEventListener('resize', function() {
            Chart.helpers.each(Chart.instances, function(instance) {
                instance.resize();
            });
        });
    </script>
</body>
</html>