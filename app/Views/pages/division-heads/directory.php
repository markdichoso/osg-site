<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4 text-primary font-['Outfit']">OSG Officials and Heads</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">Meet our dedicated team of legal professionals committed to serving the Republic of the Philippines with excellence and integrity.</p>
        </div>

        <div class="mb-8 bg-gray-50 p-6 rounded-xl">
            <div class="employee-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="employeeGrid">



                <?php

                $name = array(
                    'Dizon, Ma. Antonia Edita, C, Assistant Solicitor General, Legal',
                    'Dela Cruz-Galandines, Marissa, B, Assistant Solicitor General, Legal',
                    'Panga, Eric Remegio, O, Assistant Solicitor General, Legal',
                    'Sanchez-Corro, Ellaine Rose, A, Assistant Solicitor General, Legal',
                    'Se-Rondain, Ma. Cielo, G, Assistant Solicitor General, Legal',
                    'Laragan, Thomas, M, Assistant Solicitor General, Legal',
                    'Solomon, Anna Esperanza, R, Assistant Solicitor General, Legal',
                    'Agno-Canuto, Myrna, N, Assistant Solicitor General, Legal',
                    'Ocampo, Hermes, L, Assistant Solicitor General, Legal',
                    'Rigodon, Raymund, I, Assistant Solicitor General, Legal',
                    'Acantilado, Maria Hazel, V, Assistant Solicitor General, Legal',
                    'Miranda, Angelita, V, Assistant Solicitor General, Legal',
                    'Salvador, Alexander, S, Assistant Solicitor General, Legal',
                    'Sardillo-Salom, Maria Victoria, V, Assistant Solicitor General, Legal',
                    'Castañeda-De Vera, Diana, H, Assistant Solicitor General, Legal',
                    'Medrano, Gilbert, U, Assistant Solicitor General, Legal',
                    'Cundangan, James, L, Assistant Solicitor General, Legal',
                    'Ong, Karen, A, Assistant Solicitor General, Legal',
                    'Millan-Decano, Sharon, E, Assistant Solicitor General, Legal',
                    'Reyes, Arleen, T, Assistant Solicitor General, Legal',
                    'Ruaya, Sonny Von, N, Assistant Solicitor General, Legal',
                    'Ortha II, George, O, Assistant Solicitor General, Legal',
                    'Yu, Jane, E, Assistant Solicitor General, Legal',
                    'Fandialan-Legaspi, Jennifer, F, Assistant Solicitor General, Legal',
                    'Cruz, Sarah Mae, S, Assistant Solicitor General, Legal',
                    'Camitan, Samantha, P, Assistant Solicitor General, Legal',
                    'Perete, Markk, L, Assistant Solicitor General, Legal',
                    'Aguirre, Linda Mae, C, Assistant Solicitor General, Legal',
                    'Polinar, Orlando, P, Assistant Solicitor General, Legal',
                    'Santos, Eduardo Alejandro, O, Director IV, Case Management Service',
                );

                ?>


                <?php
                for ($i = 0; $i <= 29; $i++) {
                    $name_check = explode(",", $name[$i]);
                    $fullname = $name_check[1] . " " . $name_check[2] . ". " . $name_check[0];
                ?>
                    <div class="employee-card bg-white rounded-xl shadow-sm overflow-hidden" data-department="<?php echo $name_check[4]; ?>" data-name="<?php echo $fullname; ?>" data-position="ASG">
                        <div class="flex h-48">
                            <div class="w-2/6 overflow-hidden">
                                <img src="<?php echo base_url(); ?>images/about/office-directory/<?php echo $name_check[0] . "," . $name_check[1]; ?>.png" alt="ASG <?php echo $name_check[0]; ?>" class="employee-photo h-full object-cover object-top">
                            </div>
                            <div class="w-3/5 p-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1"><?php echo $fullname; ?></h3>
                                    <p class="text-gray-600 text-sm mb-2"><?php echo $name_check[3]; ?></p>
                                    <?php
                                    if ($name_check[3] !== " Director IV") {
                                    ?>
                                        <div class="department-tag inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium mb-3"><?php echo $name_check[4]; ?></div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="department-tag inline-block bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium mb-3"><?php echo $name_check[4]; ?></div>
                                    <?php
                                    }
                                    ?>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>


            </div>
        </div>
    </div>

</section>