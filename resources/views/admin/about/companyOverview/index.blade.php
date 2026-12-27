@extends('layouts/admin')

@section('title', 'About Us Management')

@section('content')

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;">
                About Us Management
            </h2>
            <p style="color: var(--text-muted); font-size: 14px;">
                Manage and overview all About Us page sections.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.about.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create
            </a>
        </div>
    </div>


    <!-- Overview Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">

        <div class="card" style="padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        Total Sections
                    </p>
                    <h2 style="font-size: 28px; color: #fff; font-weight: 700;">
                        7
                    </h2>
                </div>
                <i class="fa-solid fa-layer-group" style="font-size: 30px; color: var(--accent);"></i>
            </div>
        </div>

        <div class="card" style="padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        Company Information
                    </p>
                    <h2 style="font-size: 28px; color: #fff; font-weight: 700;">
                        1
                    </h2>
                </div>
                <i class="fa-solid fa-building" style="font-size: 30px; color: var(--accent);"></i>
            </div>
        </div>

        <div class="card" style="padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        Commitment Sections
                    </p>
                    <h2 style="font-size: 28px; color: #fff; font-weight: 700;">
                        3
                    </h2>
                </div>
                <i class="fa-solid fa-handshake" style="font-size: 30px; color: var(--accent);"></i>
            </div>
        </div>

        <div class="card" style="padding: 22px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        Mission & Vision
                    </p>
                    <h2 style="font-size: 28px; color: #fff; font-weight: 700;">
                        2
                    </h2>
                </div>
                <i class="fa-solid fa-bullseye" style="font-size: 30px; color: var(--accent);"></i>
            </div>
        </div>

    </div>


    <!-- About Us Content -->
    <div class="card">

        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span class="card-title">
                About Us Page Sections
            </span>

            <span class="badge badge-success">
                Static Content
            </span>
        </div>

        <div class="card-body" style="padding: 0;">

            <div class="table-responsive">
                <table class="admin-table">

                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Section</th>
                            <th>Description</th>
                            <th>Content Type</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Company Introduction -->
                        <tr>
                            <td>01</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-building" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Company Introduction</strong>
                                </div>
                            </td>
                            <td>
                                About TexEurop and company overview.
                            </td>
                            <td>Text & Information</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Compliance -->
                        <tr>
                            <td>02</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-shield-halved" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Compliance</strong>
                                </div>
                            </td>
                            <td>
                                International laws, Human Rights, Social Compliance, C-TPAT and Labor Law.
                            </td>
                            <td>Image & Text</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Employee Commitment -->
                        <tr>
                            <td>03</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-users" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Employee & Social Commitment</strong>
                                </div>
                            </td>
                            <td>
                                Employee development, sponsorship, sports and charity activities.
                            </td>
                            <td>Image & Text</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Sustainable Development -->
                        <tr>
                            <td>04</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-leaf" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Sustainable Development</strong>
                                </div>
                            </td>
                            <td>
                                Ethical manufacturing, OEKO-TEX, energy saving and waste management.
                            </td>
                            <td>Image & Text</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Mission -->
                        <tr>
                            <td>05</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-bullseye" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Our Mission</strong>
                                </div>
                            </td>
                            <td>
                                Company mission and business objectives.
                            </td>
                            <td>Text & Information</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Vision -->
                        <tr>
                            <td>06</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-eye" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Our Vision</strong>
                                </div>
                            </td>
                            <td>
                                Company vision and future goals.
                            </td>
                            <td>Text & Information</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                        <!-- Why Choose Us -->
                        <tr>
                            <td>07</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-star" style="color: var(--accent); font-size: 18px;"></i>
                                    <strong>Why Choose TexEurop</strong>
                                </div>
                            </td>
                            <td>
                                Quality, Innovation, Skilled Team and Customer Trust.
                            </td>
                            <td>Text & Information</td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>
    </div>


    <!-- Information Notice -->
    <div class="card" style="margin-top: 25px; padding: 20px; border-left: 3px solid var(--accent);">

        <div style="display: flex; align-items: flex-start; gap: 15px;">

            <i class="fa-solid fa-circle-info" style="font-size: 24px; color: var(--accent);"></i>

            <div>
                <h4 style="color: #fff; font-size: 15px; margin-bottom: 8px;">
                    Static About Us Content
                </h4>

                <p style="color: var(--text-muted); font-size: 13px; line-height: 1.8; margin: 0;">
                    All About Us page contents are currently maintained statically
                    inside the Blade view file. No database records or dynamic CRUD
                    operations are required at this stage. To update any content,
                    edit the corresponding About Us Blade file.
                </p>
            </div>

        </div>

    </div>

@endsection
