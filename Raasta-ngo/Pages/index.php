<?php
session_start();
include("../connection/connection.php");
include("./header.php");

$org_id = $_SESSION['organization_id'] ?? 1;
$sql = "SELECT program_id, name, category, capacity, start_date, end_date, capacity, seats_filled, status 
FROM programs WHERE organization_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-sm-12">
        <div class="home-tab">
          <div class="d-sm-flex align-items-center justify-content-between border-bottom">
            <ul class="nav nav-tabs" role="tablist">
              <li class="nav-item">
                <a class="nav-link active ps-0" id="home-tab" data-bs-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">Overview</a>
              </li>
            </ul>

          </div>
          <div class="tab-content tab-content-basic">
            <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
              <div class="row">
                <div class="col-sm-12">
                  <div class="statistics-details d-flex align-items-center justify-content-between">
                    <div>
                      <p class="statistics-title">Scholarships</p>
                      <h3 class="rate-percentage">50</h3>
                      <p class="text-danger d-flex"><i class="mdi mdi-menu-down"></i><span>-0.5%</span></p>
                    </div>
                    <div>
                      <p class="statistics-title">NGOS</p>
                      <h3 class="rate-percentage">29</h3>
                      <p class="text-success d-flex"><i class="mdi mdi-menu-up"></i><span>+0.1%</span></p>
                    </div>
                    <div>
                      <p class="statistics-title">Loans</p>
                      <h3 class="rate-percentage">70</h3>
                      <p class="text-danger d-flex"><i class="mdi mdi-menu-down"></i><span>68.8</span></p>
                    </div>
                    <div class="d-none d-md-block">
                      <p class="statistics-title">Applications</p>
                      <h3 class="rate-percentage">100</h3>
                      <p class="text-success d-flex"><i class="mdi mdi-menu-down"></i><span>+0.8%</span></p>
                    </div>
                    <div class="d-none d-md-block">
                      <p class="statistics-title">Programs</p>
                      <h3 class="rate-percentage">90</h3>
                      <p class="text-danger d-flex"><i class="mdi mdi-menu-down"></i><span>68.8</span></p>
                    </div>
                    <div class="d-none d-md-block">
                      <p class="statistics-title">Upcoming Deadline</p>
                      <h3 class="rate-percentage">50</h3>
                      <p class="text-success d-flex"><i class="mdi mdi-menu-down"></i><span>+0.8%</span></p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-8 d-flex flex-column">
                  <div class="row flex-grow">
                    <div class="col-12 grid-margin stretch-card">
                      <div class="card card-rounded">
                        <div class="card-body">
                          <div class="d-sm-flex justify-content-between align-items-start">
                            <div>
                              <h4 class="card-title card-title-dash">Applicants Overview</h4>
                              <p class="card-subtitle card-subtitle-dash">Number of applicants per program</p>
                            </div>
                            <div>
                              <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle toggle-dark btn-lg mb-0 me-0" type="button" id="dropdownMenuButtonApplicants" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  This month
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButtonApplicants">
                                  <h6 class="dropdown-header">Settings</h6>
                                  <a class="dropdown-item" href="#">This week</a>
                                  <a class="dropdown-item" href="#">This month</a>
                                  <a class="dropdown-item" href="#">This year</a>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="d-sm-flex align-items-center mt-1 justify-content-between">
                            <div class="d-sm-flex align-items-center mt-4 justify-content-between">
                              <h2 class="me-2 fw-bold" id="totalApplicants">0</h2>
                              <h4 class="me-2">Applicants</h4>
                            </div>
                            <div class="me-3">
                              <div id="applicantsOverview-legend"></div>
                            </div>
                          </div>

                          <div class="chartjs-bar-wrapper mt-3">
                            <canvas id="applicantsOverview"></canvas>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row flex-grow">
                    <div class="col-12 grid-margin stretch-card">
                      <div class="card card-rounded">
                        <div class="card-body">
                          <div class="d-sm-flex justify-content-between align-items-start">
                            <div>
                              <h4 class="card-title card-title-dash">Programs</h4>
                              <p class="card-subtitle card-subtitle-dash">Your active programs</p>
                            </div>
                            <div>
                              <a href="add_programs.php" class="btn btn-primary btn-lg text-white mb-0 me-0">
                                <i class="mdi mdi-plus"></i> Add new program
                              </a>
                            </div>
                          </div>

                          <div class="table-responsive mt-1">
                            <table class="table select-table">
                              <thead>
                                <tr>
                                  <th>Program Name</th>
                                  <th>Category</th>
                                  <th>Duration</th>
                                  <th>Progress</th>
                                  <th>Status</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php while ($row = $result->fetch_assoc()):
                                  $progress = 0;
                                  if ($row['capacity'] > 0) {
                                    $progress = round(($row['seats_filled'] / $row['capacity']) * 100);
                                  }
                                  switch ($row['status']) {
                                    case 'upcoming':
                                      $badgeClass = 'badge-opacity-primary';
                                      break;
                                    case 'ongoing':
                                      $badgeClass = 'badge-opacity-warning';
                                      break;
                                    case 'completed':
                                      $badgeClass = 'badge-opacity-success';
                                      break;
                                    case 'cancelled':
                                      $badgeClass = 'badge-opacity-danger';
                                      break;
                                    default:
                                      $badgeClass = 'badge-opacity-secondary';
                                  }
                                ?>
                                  <tr>
                                    <td>
                                      <a href="program_details.php?id=<?= $row['program_id'] ?>" style="text-decoration: none; color: inherit; font-weight: 500;">
                                        <?= htmlspecialchars($row['name']) ?>
                                      </a>
                                    </td>

                                    <td><?= htmlspecialchars($row['category']) ?></td>
                                    <td><?= date("d M Y", strtotime($row['start_date'])) ?> - <?= date("d M Y", strtotime($row['end_date'])) ?></td>
                                    <td>
                                      <div class="d-flex justify-content-between align-items-center mb-1 max-width-progress-wrap">
                                        <p class="text-success"><?= $progress ?>%</p>
                                        <p><?= $row['seats_filled'] ?>/<?= $row['capacity'] ?></p>
                                      </div>
                                      <div class="progress progress-md">
                                        <div class="progress-bar <?= ($progress < 50) ? 'bg-danger' : 'bg-success' ?>" role="progressbar" style="width: <?= $progress ?>%" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                      </div>
                                    </td>
                                    <td>
                                      <div class="badge <?= $badgeClass ?>"><?= ucfirst($row['status']) ?></div>
                                    </td>
                                  </tr>
                                <?php endwhile; ?>
                              </tbody>
                            </table>
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 d-flex flex-column">
                  <div class="row flex-grow">
                    <div class="col-12 grid-margin stretch-card">
                      <div class="card card-rounded">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-lg-12">
                              <div class="d-flex justify-content-between align-items-center">
                                <h4 class="card-title card-title-dash">Organization Todo List</h4>
                                <div class="add-items d-flex mb-0">
                                  <button class="add btn btn-icons btn-rounded btn-primary todo-list-add-btn text-white me-0 pl-12p">
                                    <i class="mdi mdi-plus"></i>
                                  </button>
                                </div>
                              </div>
                              <div class="list-wrapper">
                                <ul class="todo-list todo-list-rounded">
                                  <!-- Task 1 -->
                                  <li class="d-block">
                                    <div class="form-check w-100">
                                      <label class="form-check-label">
                                        <input class="checkbox" type="checkbox"> Review new program applications <i class="input-helper rounded"></i>
                                      </label>
                                      <div class="d-flex mt-2">
                                        <div class="ps-4 text-small me-3">03 Oct 2025</div>
                                        <div class="badge badge-opacity-warning me-3">Pending</div>
                                        <i class="mdi mdi-flag ms-2 flag-color"></i>
                                      </div>
                                    </div>
                                  </li>

                                  <!-- Task 2 -->
                                  <li class="d-block">
                                    <div class="form-check w-100">
                                      <label class="form-check-label">
                                        <input class="checkbox" type="checkbox" checked> Approve volunteer onboarding <i class="input-helper rounded"></i>
                                      </label>
                                      <div class="d-flex mt-2">
                                        <div class="ps-4 text-small me-3">01 Oct 2025</div>
                                        <div class="badge badge-opacity-success me-3">Completed</div>
                                      </div>
                                    </div>
                                  </li>

                                  <!-- Task 3 -->
                                  <li>
                                    <div class="form-check w-100">
                                      <label class="form-check-label">
                                        <input class="checkbox" type="checkbox"> Update donor database <i class="input-helper rounded"></i>
                                      </label>
                                      <div class="d-flex mt-2">
                                        <div class="ps-4 text-small me-3">05 Oct 2025</div>
                                        <div class="badge badge-opacity-warning me-3">Pending</div>
                                      </div>
                                    </div>
                                  </li>

                                  <!-- Task 4 -->
                                  <li class="border-bottom-0">
                                    <div class="form-check w-100">
                                      <label class="form-check-label">
                                        <input class="checkbox" type="checkbox"> Prepare monthly financial report <i class="input-helper rounded"></i>
                                      </label>
                                      <div class="d-flex mt-2">
                                        <div class="ps-4 text-small me-3">30 Sep 2025</div>
                                        <div class="badge badge-opacity-danger me-3">Overdue</div>
                                      </div>
                                    </div>
                                  </li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row flex-grow">
                    <div class="col-12 grid-margin stretch-card">
                      <div class="card card-rounded">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-lg-12">
                              <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                  <h4 class="card-title card-title-dash">Applicants</h4>
                                </div>
                                <div>
                                  <div class="dropdown">
                                    <button class="btn btn-light dropdown-toggle toggle-dark btn-lg mb-0 me-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Month Wise </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                      <h6 class="dropdown-header">week Wise</h6>
                                      <a class="dropdown-item" href="#">Year Wise</a>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="mt-3">
                                <canvas id="leaveReport"></canvas>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row flex-grow">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:partials/_footer.html -->

  <?php include("../Pages/footer.php"); ?>