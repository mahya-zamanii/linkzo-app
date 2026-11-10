///////////////////// myBarGraph /////////////////////

var ctx = document.getElementById('myBarGraph');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['قرمز', 'آبی', 'زرد', 'سبز', 'بنفش', 'نارنجی'],
        datasets: [{
            label: 'کارمند',
            backgroundColor: linkzoAdminConfig.primary,
            data: [10, 40, 5, 38, 27, 12, 29, 17, 40],
        }, {
            label: 'مهندس',
            backgroundColor: linkzoAdminConfig.secondary,
            data: [-15, -20, -5, -40, -24, -12, 25, -15, -23],
        }, {
            label: 'حراست',
            backgroundColor: linkzoAdminConfig.success,
            data: [16, 25, 5, 31, 30, 12, 19, 19, 27],
        }, {
            label: 'سیاستمدار',
            backgroundColor: linkzoAdminConfig.info,
            data: [-10, -15, -5, -33, -26, -12, -26, -12, -34],
        }]
    },
    options: {
        scales: {

            x: {
            },

            y: {
                beginAtZero: true,
            }
        },
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});


///////////////////// myGraph /////////////////////

var ctx = document.getElementById('myGraph');
var myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['قرمز', 'آبی', 'زرد', 'سبز', 'بنفش', 'نارنجی'],
        datasets: [{
            label: 'کارمند',
            backgroundColor: linkzoAdminConfig.primary,
            data: [20,  -10, 5, -38, 27, -12, 29, -17, 40],
          
            borderColor: linkzoAdminConfig.primary,
            tension: 0.5
        }, {
            label: 'حراست',
            backgroundColor: linkzoAdminConfig.secondary,
            data: [16, 25, -20, 31, 30, 12, 19, 19, 27],
            borderColor: linkzoAdminConfig.secondary,
            tension: 0.5

        },
        {
            label: 'سیاستمدار',
            backgroundColor: linkzoAdminConfig.info,
            data: [26, 35, 15, 21, 15, 22, 19, 10, 27],
            borderColor: linkzoAdminConfig.info,
        

        },

        ]
    },
    options: {
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});



///////////////////// myRadarGraph /////////////////////


var ctx = document.getElementById('myRadarGraph');

var myChart = new Chart(ctx, {
    type: 'radar',
    data: {
        labels: ['خوردن','نوشیدن','خوابیدن','طراحی','کد نویسی','دوچرخه سوارب','دوین'],
        datasets: [{
            label: 'اولین داده من',
            data: [65, 59, 70, 79, 56, 55, 40],
            fill: true,
            backgroundColor: 'rgba(99, 98, 231, 0.2)',
            borderColor: linkzoAdminConfig.primary,
            pointBackgroundColor: linkzoAdminConfig.primary,
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: linkzoAdminConfig.primary
          }, {
            label: 'دومین داده من',
            data: [28, 48, 40, 19, 76, 27, 80],
            fill: true,
            backgroundColor: 'rgba(255, 197, 0, 0.2)',
            borderColor: linkzoAdminConfig.secondary,
            pointBackgroundColor:linkzoAdminConfig.secondary,
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: linkzoAdminConfig.secondary
          }]    
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        elements: {
            line: {
                borderWidth: 2
            }
        },
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});


///////////////////// mypolarareaChart /////////////////////

var ctx = document.getElementById('mypolarareaChart');
var myChart = new Chart(ctx, {
    type: 'polarArea',
    data: {
        labels: ['قرمز', 'آبی', 'زرد', 'سبز', 'بنفش'],
        datasets: [{
            label: 'اولین داده من',
            data: [11, 16, 7, 3, 14],
            backgroundColor: [
                linkzoAdminConfig.primary,
              linkzoAdminConfig.secondary,
              linkzoAdminConfig.success,
              linkzoAdminConfig.light_1,
              linkzoAdminConfig.warning   
            ]
          }]
    
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});

///////////////////// myDoughnutGraph /////////////////////

	
// var ctx = document.getElementById('myDoughnutGraph');
// var myChart = new Chart(ctx, {
// 		type: 'doughnut',
// 		data: {
// 			labels: ['قرمز', 'آبی', 'زرد', 'سبز'],
// 			datasets: [{
// 				data: [300, 50, 100, 150,250],
// 				backgroundColor: ["#62C1C1","#92C348", "#EC6362", "#B4B4B5", "#BFE5E5" ],
// 				hoverBackgroundColor: [ "#62C1C1", "#92C348", "#EC6362", "#B4B4B5", "#BFE5E5" ],
// 				borderWidth: 0,
// 				borderColor: ["#62C1C1","#92C348", "#EC6362", "#B4B4B5","#BFE5E5" ],
// 				hoverBorderWidth: 2,
// 			}]
// 		},
// 		options: {
// 			responsive: true,
// 			legend: {
// 				position: 'bottom',
// 				reverse: false,
// 				labels: {
// 					padding: 25,
// 					fontSize: 12,
// 					fontColor: 'rgb(0, 0, 0)'
// 				}
// 			},
// 			tooltips: {
// 				enabled: true,
// 			},
// 			cutoutPercentage: 70,
// 			rotation: -0.5 * Math.PI,
// 			circumference: 2 * Math.PI,
// 			title: {
// 				display: true,
// 				text: 'Chart.js Doughnut Chart'
// 			},
// 			animation: {
// 				animateScale: true,
// 				animateRotate: true
// 			},
		
// 		}
//     });

var ctx = document.getElementById('myDoughnutGraph');
var myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: [
            'قرمز','آبی','زرد','سبز', 'بنفش'],
        datasets: [{
            label: 'اولین داده من',
            data: [300, 50, 100, 250,150],
            backgroundColor: [
                linkzoAdminConfig.primary,
              linkzoAdminConfig.danger,
              linkzoAdminConfig.success,
              linkzoAdminConfig.warning,
              linkzoAdminConfig.secondary   
            ]
          }]
    
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        pluginS:{
            legend: {
                position: 'bottom'
            }
        },
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});


///////////////////// mypolarareaChart /////////////////////

var ctx = document.getElementById('mymixchart');
var mixedChart  = new Chart(ctx, {
    type: 'bar',
    data: {
        datasets: [{
            type: 'bar',
            label: 'مجموعه داده نمودار ستونی',
            data: [10, 40, 30, 66, 20, 46, 80, 40, 70],
            backgroundColor: [
                linkzoAdminConfig.primary,
              linkzoAdminConfig.secondary,
              linkzoAdminConfig.info,
              linkzoAdminConfig.warning,
              linkzoAdminConfig.secondary,
              linkzoAdminConfig.success,
              linkzoAdminConfig.primary,
              linkzoAdminConfig.info,
              linkzoAdminConfig.secondary   
            ]
        }, {
            type: 'line',
            label: 'مجموعه داده نمودار خطی',
            data: [30, 50, 60, 80, 70, 50, 90, 57,91],
            borderColor: linkzoAdminConfig.primary,
            pointBackgroundColor: [linkzoAdminConfig.primary],
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: '#fff',
            pointHoverBorderColor: linkzoAdminConfig.primary
        }],
        labels: ['دی', 'بهمن', 'اسفند', 'فروردین', 'اردیبهشت' , 'خرداد', 'تیر' , 'مرداد', 'شهریور']
    
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        tooltips: {
            rtl: true
        },legend: {
            rtl: true
        }
    }
});