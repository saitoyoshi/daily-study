#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[10];
  scanf("%s", s);
  int rpos,mpos;
  for (int i =0; i<3;i++) {
	if (s[i] == 'R') {
		rpos = i;
	}
  }
  for (int i =0; i<3;i++) {
	if (s[i] == 'M') {
		mpos = i;
	}
  }
  if (rpos < mpos) {
	puts("Yes");
  } else {
	puts("No");
  }
  return 0;
}
