









                        <select name="doctor" required>

                            <option value="">Choose Doctor</option>

                            <?php foreach ($doctors as $item): ?>

                                <option value="<?php echo e($item); ?>"
                                    <?php if ($doctor === $item) echo "selected"; ?>>

                                    <?php echo e($item); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="form-group">

                        <label>Appointment Date *</label>

                        <input
                            type="date"
                            name="appointment_date"
                            value="<?php echo e($appointment_date); ?>"
                            min="<?php echo date('Y-m-d'); ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label>Appointment Time *</label>

                        <select name="appointment_time" required>

                            <option value="">Select Time</option>

                            <?php foreach ($times as $item): ?>

                                <option value="<?php echo $item; ?>"
                                    <?php if ($appointment_time === $item) echo "selected"; ?>>

                                    <?php echo $item; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- HEALTH INFORMATION -->

                    <div class="section-title">
                        03. Health Information
                    </div>


                    <div class="form-group full">

                        <label>Problem / Symptoms *</label>

                        <textarea
                            name="problem"
                            placeholder="Describe your health concern..."
                            required
                        ><?php echo e($problem); ?></textarea>

                    </div>


                    <div class="form-group full">

                        <label>Additional Notes</label>

                        <textarea
                            name="notes"
                            placeholder="Enter any additional information..."
                        ><?php echo e($notes); ?></textarea>

                    </div>


                </div>


                <!-- SUBMIT BUTTON -->

                <button type="submit" class="submit-btn">

                    Confirm Appointment →

                </button>


                <p class="note">

                    Your information is used for appointment management.

                </p>


            </form>

        </div>

    </div>

</div>

</body>
</html>





