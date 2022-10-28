<?php

require_once("layout/layout_top.php");

?>

<div class="row text-center py-5">
  <style>
    .title-s-1 {
      font-size: calc(5rem + 1.7vw);
    }

    .title-s-2 {
      font-size: calc(.5rem + .4vw);
    }
  </style>
  <div class="col-4">
    <h3 class="title-s-1 mb-0">6</h3>
    <p class="title-s-2">MONTHS TO GET TO MARS</p>
  </div>
  <div class="col-4">
    <h3 class="title-s-1 mb-0">2</h3>
    <p class="title-s-2">MOONS</p>
  </div>
  <div class="col-4">
    <h3 class="title-s-1 mb-0">14</h3>
    <p class="title-s-2">ORBITING SATELLITES</p>
  </div>
</div>

<div class="row py-5">
  <div class="col-12 col-md-6">
    <h3>WHY MARS?</h3>
    <p>
      At an average distance of 140 million miles, Mars is one of Earth's closest habitable neighbors.
      Mars is about half again as far from the Sun as Earth is, so it still has decent sunlight. It is a little cold,
      but we can warm it up. Its atmosphere is primarily CO2 with some nitrogen and argon and a few other trace elements,
      which means that we can grow plants on Mars just by compressing the atmosphere. Gravity on Mars is about 38% of that of Earth,
      so you would be able to lift heavy things and bound around. Furthermore, the day is remarkably close to that of Earth.
    </p>
  </div>
  <div class="col-12 col-md-6">
    <table class="table">
      <tbody>
        <tr>
          <td>Diameter</td>
          <td class="text-end">6,791 km / <span class="text-muted">4,220 mi</span></td>
        </tr>
        <tr>
          <td>Day Length</td>
          <td class="text-end">24 hrs 37 min</td>
        </tr>
        <tr>
          <td>Force of Gravity</td>
          <td class="text-end">38% of Earth</td>
        </tr>
        <tr>
          <td>Avg Distance from Earth</td>
          <td class="text-end">225Mkm / <span class="text-muted">140Mmi</span></td>
        </tr>
        <tr>
          <td>Age</td>
          <td class="text-end">4.5 billion years</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<div class="row py-5">
  <div class="col-12 col-md-6">
    <h3>TO MARS AND BACK</h3>
    <p>
      Together the Starship spacecraft and Super Heavy rocket create a reusable transportation system capable
      of on orbit refueling and leveraging Mars’ natural H2O and CO2 resources to refuel on the surface of Mars.
    </p>
  </div>
  <div class="col-12 col-md-6">
    <img class='w-100 rounded' src="assets/img/tmab.png" />
  </div>
</div>

<div class="row py-5">
  <div class="col-12 col-md-6">
    <h3>ON-ORBIT REFILLING</h3>
    <p>
      Starship leverages tanker vehicles (essentially the Starship spacecraft minus the windows) to refill the
      Starship spacecraft in low-Earth orbit prior to departing for Mars. Refilling on-orbit enables the transport of
      up to 100 tons all the way to Mars. And if the tanker ship has high reuse capability, the primary cost is that of
      the propellant, and the cost of oxygen and methane is extremely low.
    </p>
  </div>
  <div class="col-12 col-md-6">
    <h3>LANDING ON MARS</h3>
    <p>
      Starship will enter Mars’ atmosphere at 7.5 kilometers per second and decelerate aerodynamically.
      The vehicle’s heat shield is designed to withstand multiple entries, but given that the vehicle is coming into Mars’ atmosphere so hot,
      we still expect to see some ablation of the heat shield (similar to wear and tear on a brake pad).
      The engineering video below simulates the physics of Mars entry for Starship.
    </p>
    <a class="btn btn-outline-secondary" href="https://www.youtube.com/watch?v=5seefpjMQJI" target="_blank">WATCH SIMULATION</a>
  </div>
</div>

<div class="row py-5">
  <div class="col-12 col-md-6">
    <h3>STARSHIP</h3>
    <p>
    Starship will be the world’s most powerful launch vehicle ever developed, with the ability to carry in excess of 100 metric tonnes to Earth orbit. 
    Drawing on an extensive history of launch vehicle and engine development programs, SpaceX has been rapidly iterating on the design of 
    Starship with orbital-flight targeted for 2020.
    </p>
    <a class="btn btn-outline-secondary" href="https://www.spacex.com/vehicles/starship" target="_blank">LEARN MORE</a>
  </div>
  <div class="col-12 col-md-6">
    <canvas id="martianchart"></canvas>
  </div>
</div>

<script>
  $(document).ready(async function() {
    $("#nav-home").addClass("active");
    await fnLoadChart();
  })

  async function fnLoadChart() {
    var data = await fnGetChartData();

    var labels = [];
    var values = [];

    $.each(data, function(i, v) {
      labels.push(v.base_name);
      values.push(v.cnt);
    });

    const ds = {
      labels: labels,
      datasets: [{
        label: '',
        data: values,
        borderColor: "#90c8ac",
        backgroundColor: "#90c8ac",
      }]
    };

    const config = {
      type: 'bar',
      data: ds,
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: false
          },
          title: {
            display: true,
            text: 'Deployed Martian'
          }
        }
      },
    };

    const myChart = new Chart(
      document.getElementById('martianchart'),
      config
    );
  }

  async function fnGetChartData() {
    return new Promise(resolve => {
      $.get("data/getchartdata.php", function(e) {
        resolve(JSON.parse(e));
      })
    });
  }
</script>

<?php

require_once("layout/layout_bottom.php");

?>