#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,x,y,z;
  scanf("%d %d %d %d",&n,&x,&y,&z);
  if (x > y) {
	if (x-1 >= z && z >= y +1) {
		puts("Yes");
		return 0;
	}
  } else if (x < y) {
	if (x+1 <= z && z <= y-1) {
		puts("Yes");
		return 0;
	}
  }
  puts("No");
  return 0;
}
