CREATE OR REPLACE PROCEDURE addStudent (
    p_student_id OUT studentdata.id%TYPE,
    p_username IN users.username%TYPE,
    p_password IN users.password%TYPE,
    p_first_name IN users.first_name%TYPE,
    p_last_name IN users.last_name%TYPE,
    p_age in users.last_name%TYPE,
    p_address in users.address%TYPE,
    p_role in users.role%TYPE,
    p_is_active in users.is_active%TYPE,
    p_student_type IN studentdata.student_type%TYPE,
    p_admissiondate IN studentdata.admission_date%TYPE,
    p_status IN studentdata.status%TYPE
) AS
    v_initial CHAR(2);
    v_seq_num NUMBER;
BEGIN
    -- Extract the first two letters from the first name
    v_initial := UPPER(SUBSTR(p_first_name, 1, 2));

    -- Retrieve the current maximum sequence number
    SELECT NVL(MAX(TO_NUMBER(SUBSTR(id, 3))), 0) + 1
    INTO v_seq_num
    FROM studentdata;

    -- Pad the sequence number with zeros if necessary
    v_seq_num := LPAD(v_seq_num, 6, '0');

    -- Concatenate the initials and sequence number to generate the student ID
    p_student_id := v_initial || v_seq_num;

    INSERT INTO users(username, password, first_name, last_name, age, address, role, is_active)
    values(p_username, p_password, p_first_name, p_last_name, p_age,p_address, p_role, p_is_active);

    INSERT INTO studentdata(id, student_name, student_type, admission_date, status)
    values(p_student_id, p_username, p_student_type, p_admissiondate, p_status);

    commit;
    EXCEPTION
    WHEN OTHERS THEN
        ROLLBACK;
        DBMS_OUTPUT.PUT_LINE('Error: ' || SQLERRM);
END addStudent;
/
